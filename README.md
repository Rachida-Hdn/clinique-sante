# 🏥 Clinique Santé — Système de Gestion de Clinique (PFE)

Système complet de gestion de clinique développé en **PHP natif (PDO)**, architecture **MVC**, avec 3 espaces utilisateurs : **Admin**, **Médecin**, **Patient**.

---

## 📦 Contenu du projet

```
clinique-sante/
├── config/             → Database.php (connexion PDO), config.php
├── includes/           → functions.php (utilitaires), auth.php (sessions/rôles)
├── models/             → User, Patient, Medecin, RendezVous, DossierMedical, Facture, Specialite
├── sql/                → clinique_sante.sql (schéma complet + données de départ)
└── public/             → RACINE WEB (à pointer avec Apache/XAMPP)
    ├── index.php        → Page d'accueil (design fourni)
    ├── medecins.php      → Liste publique des médecins
    ├── css/, js/
    ├── auth/            → login, register, logout, forgot/reset password
    ├── admin/           → dashboard, patients, médecins, rendez-vous, dossiers, factures, spécialités, profil
    ├── medecin/         → dashboard, rendez-vous, patients, dossiers, profil
    └── patient/         → dashboard, rendez-vous (réservation), dossiers, factures, profil
```

## ⚙️ Installation avec XAMPP

1. Copie le dossier **`clinique-sante`** dans `C:\xampp\htdocs\` (Windows) ou `/Applications/XAMPP/htdocs/` (Mac).
2. Démarre **Apache** et **MySQL** depuis le panneau XAMPP.
3. Ouvre **phpMyAdmin** (`http://localhost/phpmyadmin`) → onglet **Importer** → sélectionne `sql/clinique_sante.sql` → **Exécuter**.
   (Cela crée la base `clinique_sante` avec toutes les tables + le compte admin + 6 spécialités de départ.)
4. Ouvre ton navigateur sur :
   👉 **`http://localhost/clinique-sante/public/index.php`**

### 🔑 Compte administrateur par défaut
```
Email    : admin@clinique-sante.ma
Password : Admin@123
```
⚠️ Change ce mot de passe après la première connexion (page "Mon profil").

## ✅ Fonctionnalités testées et validées

J'ai testé le projet de bout en bout avec un vrai serveur PHP + MySQL avant de te le livrer :
- Inscription patient + connexion (3 rôles)
- Admin : ajouter/modifier/supprimer patients, médecins, spécialités
- Admin : créer un rendez-vous, changer son statut, le supprimer
- Patient : réserver un rendez-vous en ligne (créneaux réels selon dispo du médecin), l'annuler
- Médecin : voir ses rendez-vous, les confirmer/terminer, créer un dossier médical
- Patient : consulter son dossier médical, ses factures, télécharger une facture en PDF
- Admin : créer une facture, la marquer payée, télécharger en PDF
- Dashboard admin avec graphique Chart.js (revenus par mois)
- Calendrier interactif (FullCalendar.js) — vues Jour/Semaine/Mois pour les 3 espaces
- Section "Nos Chiffres" sur la homepage (statistiques live + animation count-up)
- Vérification des disponibilités réelles des médecins (jours + horaires) avant toute réservation

Tout fonctionne sans erreur PHP (vérifié avec `php -l` sur tous les fichiers + tests fonctionnels réels).

## 📅 Disponibilités des médecins

Chaque médecin a des `jours_disponibles` (ex: "Lun,Mar,Mer,Jeu,Ven") et un `horaire_debut`/`horaire_fin` dans son profil (modifiable dans "Mon profil" côté médecin, ou par l'admin). Quand un patient réserve un rendez-vous :
- Le formulaire charge dynamiquement (AJAX) les créneaux de 30 min réellement disponibles pour la date choisie
- Impossible de réserver un jour où le médecin ne travaille pas, ou hors de ses horaires
- Impossible de réserver un créneau déjà pris par un autre patient
- L'admin peut forcer une réservation hors horaires habituels via une case à cocher dédiée (cas exceptionnel)

## 🧾 Export PDF des factures

Chaque facture (côté admin et côté patient) a un bouton PDF (icône rouge) qui génère et affiche la facture au format PDF (via la librairie FPDF, incluse dans `vendor/fpdf/`). Le patient ne peut télécharger que ses propres factures.

## 📅 Calendrier (FullCalendar.js)

Chaque espace (admin, médecin, patient) a un onglet "Calendrier" avec vues Jour/Semaine/Mois, légende par couleur de statut, et un clic sur un rendez-vous ouvre le détail avec actions rapides (confirmer/terminer/annuler selon le rôle).

## 🔒 Sécurité intégrée

- Mots de passe hashés avec `password_hash()` (bcrypt)
- Requêtes préparées PDO partout (protection injection SQL)
- Protection CSRF sur tous les formulaires (`csrfToken()` / `verifyCsrf()`)
- `htmlspecialchars()` systématique à l'affichage (protection XSS)
- Contrôle d'accès par rôle (`requireRole()`) sur chaque page privée
- Sessions régénérées à la connexion (`session_regenerate_id`)

## 📋 Prochaines étapes possibles (à voir ensemble)

- Export PDF des factures et dossiers médicaux
- Envoi d'email réel (SMTP/PHPMailer) pour la réinitialisation de mot de passe
- Statistiques avancées supplémentaires (top médecins, taux d'annulation...)
- Upload de photo de profil réelle
- Rapport PFE (Word) + présentation PowerPoint pour la soutenance

---
*Développé pour le Projet de Fin d'Études — Faculté Pluridisciplinaire de Nador*
