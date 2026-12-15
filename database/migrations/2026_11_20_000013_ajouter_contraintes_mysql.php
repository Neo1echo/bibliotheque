<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Filets de sécurité en base, repris du MPD (phase 2) : contraintes CHECK, déclencheurs
 * et vue des adhérents exclus. Ils ne s'appliquent qu'à MySQL 8 (la base des tests
 * rapides en SQLite ne les reçoit pas). La règle elle-même reste dans les services.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $checks = [
            'ALTER TABLE categories ADD CONSTRAINT chk_categories_duree CHECK (duree_pret_jours BETWEEN 1 AND 90)',
            'ALTER TABLE livres ADD CONSTRAINT chk_livres_annee CHECK (annee IS NULL OR annee BETWEEN 1450 AND 2100)',
            'ALTER TABLE emprunts ADD CONSTRAINT chk_emprunts_prolongations CHECK (nb_prolongations <= 3)',
            'ALTER TABLE emprunts ADD CONSTRAINT chk_emprunts_dates CHECK (date_retour_prevue >= DATE(date_emprunt))',
            "ALTER TABLE emprunts ADD CONSTRAINT chk_emprunts_cloture CHECK ((statut = 'en_cours' AND date_retour_effective IS NULL AND retour_par IS NULL) OR (statut = 'rendu' AND date_retour_effective IS NOT NULL AND retour_par IS NOT NULL) OR (statut = 'perdu' AND retour_par IS NOT NULL))",
            "ALTER TABLE reservations ADD CONSTRAINT chk_reservations_notif CHECK ((statut = 'en_attente' AND date_notification IS NULL AND date_limite_retrait IS NULL) OR (statut = 'notifiee' AND date_notification IS NOT NULL AND date_limite_retrait IS NOT NULL) OR statut IN ('honoree','annulee','expiree'))",
            "ALTER TABLE sanctions ADD CONSTRAINT chk_sanctions_avertissement CHECK (type = 'exclusion' OR date_fin IS NULL)",
            'ALTER TABLE sanctions ADD CONSTRAINT chk_sanctions_dates CHECK (date_fin IS NULL OR date_fin >= date_debut)',
            "ALTER TABLE sanctions ADD CONSTRAINT chk_sanctions_levee CHECK ((levee = FALSE AND levee_par IS NULL AND date_levee IS NULL AND motif_levee IS NULL) OR (levee = TRUE AND levee_par IS NOT NULL AND date_levee IS NOT NULL AND motif_levee IS NOT NULL AND motif_levee <> ''))",
        ];
        foreach ($checks as $sql) {
            DB::statement($sql);
        }

        // SEC-01 : un même e-mail ne peut pas exister dans users et adherents
        DB::unprepared("CREATE TRIGGER trg_users_email_bi BEFORE INSERT ON users FOR EACH ROW
            BEGIN
              IF EXISTS (SELECT 1 FROM adherents WHERE email = NEW.email) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'SEC-01 : e-mail deja utilise par un adherent';
              END IF;
            END");
        DB::unprepared("CREATE TRIGGER trg_users_email_bu BEFORE UPDATE ON users FOR EACH ROW
            BEGIN
              IF NEW.email <> OLD.email AND EXISTS (SELECT 1 FROM adherents WHERE email = NEW.email) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'SEC-01 : e-mail deja utilise par un adherent';
              END IF;
            END");
        DB::unprepared("CREATE TRIGGER trg_adherents_email_bi BEFORE INSERT ON adherents FOR EACH ROW
            BEGIN
              IF NEW.email IS NOT NULL AND EXISTS (SELECT 1 FROM users WHERE email = NEW.email) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'SEC-01 : e-mail deja utilise par le personnel';
              END IF;
            END");
        DB::unprepared("CREATE TRIGGER trg_adherents_email_bu BEFORE UPDATE ON adherents FOR EACH ROW
            BEGIN
              IF NEW.email IS NOT NULL AND NOT (NEW.email <=> OLD.email)
                 AND EXISTS (SELECT 1 FROM users WHERE email = NEW.email) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'SEC-01 : e-mail deja utilise par le personnel';
              END IF;
            END");

        // RM17 : le journal est en écriture seule
        DB::unprepared("CREATE TRIGGER trg_journal_bu BEFORE UPDATE ON journal_activites FOR EACH ROW
            BEGIN
              SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'RM17 : le journal ne peut pas etre modifie';
            END");
        DB::unprepared("CREATE TRIGGER trg_journal_bd BEFORE DELETE ON journal_activites FOR EACH ROW
            BEGIN
              SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'RM17 : le journal ne peut pas etre supprime';
            END");

        // Vue : adhérents exclus à la date du jour (D18)
        DB::statement("CREATE OR REPLACE VIEW v_adherents_exclus AS
            SELECT DISTINCT s.adherent_id FROM sanctions s
            WHERE s.type = 'exclusion' AND s.levee = FALSE
              AND (s.date_fin IS NULL OR s.date_fin >= CURDATE())");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }
        DB::statement('DROP VIEW IF EXISTS v_adherents_exclus');
        foreach (['trg_users_email_bi', 'trg_users_email_bu', 'trg_adherents_email_bi', 'trg_adherents_email_bu', 'trg_journal_bu', 'trg_journal_bd'] as $t) {
            DB::unprepared("DROP TRIGGER IF EXISTS $t");
        }
    }
};
