# Résultats du plan de tests (Livrable 2)

Exécution du 13/12/2026 : `php artisan test`, PHPUnit 11, Laravel 11. 
Deux exécutions : SQLite en mémoire (rapide) et MySQL 8.0 (base `bibliotheque_test`, avec les contraintes CHECK et les déclencheurs du MPD).

**Bilan : 75 tests réussis sur 75** (524 assertions), sur les deux SGBD.

## 1. Cas de test TC-01 à TC-27 (section 16.2)

| Code | Action | Résultat attendu | Résultat obtenu | Réf. | Statut |
|---|---|---|---|---|---|
| TC-01 | Prêter un livre à un adhérent qui en a déjà trois | Refus avec motif « nombre maximum atteint » | Message « Nombre maximum d’emprunts atteint (3). », aucun 4e emprunt créé | RM2 | Réussi |
| TC-02 | Prêter un exemplaire déjà emprunté | Refus, statut inchangé | Message « Cet exemplaire est déjà emprunté. », statut toujours « emprunte » | RM5 | Réussi |
| TC-03 | Valider un prêt sans cocher « Adhérent présent » | Refus | Message de refus RM4, aucun emprunt, exemplaire disponible | RM4 | Réussi |
| TC-04 | Rendre un livre avec 5 jours de retard | Avertissement, notification, pas d’exclusion | 1 avertissement, notification « retard », aucune exclusion | RM9 | Réussi |
| TC-05 | Rendre un livre avec 10 jours de retard | Exclusion de 15 jours à partir de la restitution | Exclusion créée, date de fin = jour de restitution + 15 j | RM10 | Réussi |
| TC-06 | Prolonger une deuxième fois | Refus | 1re prolongation acceptée (+14 j), 2e refusée, nb_prolongations = 1 | RM6 | Réussi |
| TC-07 | Rendre un exemplaire réservé puis ne pas le retirer en 48 h | Réservation expirée, suivant notifié | Après 49 h : 1re réservation « expiree », 2e « notifiee » avec l’exemplaire, notification « disponible » | RM8, F-RES-03 | Réussi |
| TC-08 | Supprimer un ouvrage dont un exemplaire est emprunté | Refus avec motif | Message RM14, ouvrage conservé | RM14 | Réussi |
| TC-09 | Ouvrir la page d’administration avec un compte adhérent | Refus (403) | 403 sur Paramètres, Tableau de bord et Journal | SEC-10 | Réussi |
| TC-10 | Rechercher « ' OR 1=1 -- » | Aucun résultat parasite, requête sans effet | 0 résultat (JSON vide et page « Aucun ouvrage trouvé »), table livres intacte | SEC-15 | Réussi |
| TC-11 | Prolonger alors qu’une réservation est en attente | Refus | Message RM6 « une réservation est en attente », date inchangée | RM6 | Réussi |
| TC-12 | Prêter un exemplaire mis de côté à un autre adhérent | Refus | Refus RM16 ; l’adhérent notifié l’emprunte (type « reservation ») | RM16 | Réussi |
| TC-13 | Lever une sanction sans motif, puis avec motif | Refus, puis levée avec agent, date et motif | Erreur de validation, puis levee = vrai avec levee_par, date_levee, motif_levee | RM13 | Réussi |
| TC-14 | Ouvrir une page protégée sans être connecté | Redirection vers la connexion | Redirection vers /login pour 4 pages protégées | SEC-09 | Réussi |
| TC-15 | L’adhérent A ouvre un emprunt de l’adhérent B | Refus (403) | 403 en consultation et en prolongation ; B y accède (200) | SEC-11 | Réussi |
| TC-16 | Un bibliothécaire ouvre « Paramètres » | Refus (403) | 403 en GET et en PUT ; l’administrateur y accède | SEC-10 | Réussi |
| TC-17 | Envoyer un formulaire sans jeton CSRF | Refus (419) | Réponse 419, aucune connexion | SEC-18 | Réussi |
| TC-18 | Créer un ouvrage dont le titre contient <script> | Titre affiché comme texte | La page contient &lt;script&gt;… échappé, jamais la balise brute | SEC-17 | Réussi |
| TC-19 | Six connexions échouées de suite | Blocage (429) et lignes dans le journal | 429 à la 6e tentative, 5 lignes connexion_echouee + 1 connexion_bloquee, aucun mot de passe journalisé | SEC-04 | Réussi |
| TC-20 | Ajouter statut=desactive au formulaire de profil | Champ ignoré, statut inchangé | Téléphone modifié ; statut, e-mail, numéro et doit_changer_mdp inchangés | SEC-14 | Réussi |
| TC-21 | Se connecter avec un compte désactivé | Refus avec message générique | « Identifiants incorrects. » (personnel et adhérent) ; session ouverte fermée à la requête suivante | SEC-08 | Réussi |
| TC-22 | Rester inactif plus de 30 minutes puis cliquer | Retour à la page de connexion | À 29 min : page affichée ; après 31 min d’inactivité : redirection vers /login | SEC-06 | Réussi |
| TC-23 | Enregistrer un prêt puis consulter le journal | Ligne « pret » avec agent, date et emprunt | Ligne pret : user_id de l’agent, emprunts #id, date et IP ; visible dans le journal filtré | RM17 | Réussi |
| TC-24 | Saisir 0 ou un texte pour max_emprunts | Refus avec message d’erreur | Erreur de validation pour 0 et « trois » ; valeur 5 acceptée et journalisée | SEC-16 | Réussi |
| TC-25 | Déclarer la perte d’un exemplaire emprunté | Emprunt et exemplaire « perdu », exclusion de 15 jours | Statuts « perdu », retour_par = agent, exclusion jusqu’à J+15 | RM11 | Réussi |
| TC-26 | Se connecter avec un mot de passe provisoire puis ouvrir une autre page | Redirection vers le changement de mot de passe | Redirection forcée ; mot de passe sans chiffre refusé ; après changement, accès normal | SEC-07 | Réussi |
| TC-27 | Rendre un livre en retard puis ouvrir l’espace adhérent | Notification « retard » visible et non lue | Notification affichée, compteur présent ; marquage comme lue en fetch → 0 non lue | F-ESP-03 | Réussi |

## 2. Règles métier RM1 à RM17 (cas nominal et cas d’échec)

| Test | SQLite | MySQL |
|---|---|---|
| RM1 : un adhérent désactivé ne peut ni emprunter ni réserver ; un adhérent actif le peut | Réussi | Réussi |
| RM2 : maximum d’emprunts simultanés lu dans les paramètres | Réussi | Réussi |
| RM3 : la date de retour dépend de la durée de prêt de la catégorie | Réussi | Réussi |
| RM4 : prêt et restitution exigent la présence de l’adhérent | Réussi | Réussi |
| RM5 : un exemplaire n’est prêté qu’à un seul adhérent à la fois | Réussi | Réussi |
| RM6 : une seule prolongation, refusée en retard, en exclusion ou avec une réservation en attente | Réussi | Réussi |
| RM7 : file d’attente ; l’exemplaire rendu est mis de côté pour le premier, qui est notifié | Réussi | Réussi |
| RM8 : le délai de retrait vient des paramètres ; passé ce délai la réservation expire | Réussi | Réussi |
| RM9 : retard de 1 à 7 jours : avertissement sans exclusion (y compris par la tâche quotidienne) | Réussi | Réussi |
| RM10 : retard de plus de 7 jours : exclusion créée par la tâche, date de fin fixée à la restitution | Réussi | Réussi |
| RM11 : perte : exemplaire retiré, emprunt clôturé, exclusion à partir de la déclaration | Réussi | Réussi |
| RM12 : un adhérent exclu ne peut ni emprunter, ni réserver, ni prolonger ; à la fin de l’exclusion il le peut | Réussi | Réussi |
| RM13 : la levée exige un motif et enregistre l’agent et la date | Réussi | Réussi |
| RM14 : suppression d’un exemplaire emprunté refusée ; exemplaire libre supprimé | Réussi | Réussi |
| RM15 : une erreur au milieu d’une restitution annule toute la transaction | Réussi | Réussi |
| RM16 : un exemplaire mis de côté n’est prêté qu’à l’adhérent notifié | Réussi | Réussi |
| RM17 : les opérations sensibles sont journalisées et le journal ne peut être ni modifié ni supprimé | Réussi | Réussi |
| RM17 : le journal refuse aussi la suppression | Réussi | Réussi |

## 3. Scénarios T1 à T18 (tests fonctionnels HTTP)

| Test | SQLite | MySQL |
|---|---|---|
| T1 : s’authentifier ; redirection selon le rôle (F-AUTH-02) et régénération de la session (SEC-05) | Réussi | Réussi |
| T2 : rechercher un ouvrage par critère et voir la disponibilité | Réussi | Réussi |
| T3 : réserver un ouvrage : mise de côté immédiate ou inscription dans la file | Réussi | Réussi |
| T4 : prolonger un emprunt en ligne | Réussi | Réussi |
| T5 : consulter son espace et annuler une réservation | Réussi | Réussi |
| T6 : gérer les adhérents : ajout avec mot de passe provisoire, modification, désactivation, recherche | Réussi | Réussi |
| T7 : gérer le catalogue : saisie d’un ouvrage (ISBN contrôlé), exemplaires, suppression | Réussi | Réussi |
| T8 : prêt au guichet avec calcul de la date de retour | Réussi | Réussi |
| T9 : prêt issu d’une réservation : restitution, mise de côté, retrait confirmé au guichet | Réussi | Réussi |
| T10 : restitution à temps : exemplaire libéré, aucune sanction | Réussi | Réussi |
| T11 : déclarer une perte | Réussi | Réussi |
| T12 : gérer les réservations : réordonner la file et annuler | Réussi | Réussi |
| T13 : lever une sanction avec motif | Réussi | Réussi |
| T14 : contrôles planifiés : retards, exclusions, fins d’exclusion, expirations | Réussi | Réussi |
| T15 : paramétrer : règles de prêt et comptes du personnel (limites de F-PAR-02) | Réussi | Réussi |
| T16 : consulter les rapports et exporter en CSV | Réussi | Réussi |
| T17 : consulter le journal filtré par utilisateur, action et période | Réussi | Réussi |
| T18 : se déconnecter : la session est invalidée | Réussi | Réussi |

## 4. Exigences de sécurité complémentaires

| Test | SQLite | MySQL |
|---|---|---|
| SEC-01 : un même e-mail ne peut pas exister chez le personnel et chez les adhérents | Réussi | Réussi |
| SEC-06 : pas d’option « se souvenir de moi » | Réussi | Réussi |
| SEC-11 : un adhérent ne marque pas comme lue la notification d’un autre | Réussi | Réussi |
| SEC-12 : un bibliothécaire ne gère pas les comptes du personnel ni le journal | Réussi | Réussi |
| SEC-18 : aucune action qui modifie des données n’est accessible en GET | Réussi | Réussi |
| SEC-19 : pages d’erreur 403 et 404 sans détail technique | Réussi | Réussi |
| SEC-20 / SEC-21 : génération d’un mot de passe provisoire journalisée, sans le mot de passe | Réussi | Réussi |

## 5. Tests unitaires (fonctions de calcul)

| Test | SQLite | MySQL |
|---|---|---|
| date de retour rm3 ajoute la duree de la categorie | Réussi | Réussi |
| jours de retard calcules et nuls si a temps | Réussi | Réussi |
| date de fin d exclusion rm10 rm11 | Réussi | Réussi |
| controle du format isbn | Réussi | Réussi |
| mot de passe provisoire sec07 respecte la politique | Réussi | Réussi |
