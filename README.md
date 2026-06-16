# MediLink – Backend Laravel 11

API REST pour la plateforme de téléconsultation MediLink.  
Authentification via **Laravel Sanctum** (token Bearer).

---

## ⚙️ Installation

```bash
# 1. Cloner et installer les dépendances
composer install

# 2. Copier le fichier d'environnement
cp .env.example .env

# 3. Générer la clé d'application
php artisan key:generate

# 4. Configurer la base de données dans .env
DB_DATABASE=medilink
DB_USERNAME=root
DB_PASSWORD=

# 5. Exécuter les migrations et les seeders
php artisan migrate --seed

# 6. Créer le lien symbolique pour le stockage
php artisan storage:link

# 7. Démarrer le serveur de développement
php artisan serve
```

L'API est disponible sur **http://localhost:8000/api**

---

## 🔑 Comptes de démonstration (après `migrate --seed`)

| Rôle    | Email                    | Mot de passe |
|---------|--------------------------|--------------|
| Admin   | admin@kibrasante.bf        | password     |
| Médecin | dr.doe@kibarasante.bf       | password     |
| Médecin | dr.kabore@kibarasante.bf    | password     |
| Patient | patient@kibarasante.bf      | password     |
| Patient | fatima@kibarasante.bf       | password     |

---

## 📁 Structure du projet

```
medilink-backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/
│   │   │   ├── AuthController.php
│   │   │   ├── MedecinController.php
│   │   │   ├── RendezVousController.php
│   │   │   ├── TeleconsultationController.php
│   │   │   ├── FactureController.php
│   │   │   ├── DossierMedicalController.php
│   │   │   ├── MessageController.php
│   │   │   └── AdminController.php
│   │   ├── Middleware/
│   │   │   ├── CheckRole.php
│   │   │   └── UpdateDernierAcces.php
│   │   └── Requests/
│   │       ├── Auth/
│   │       │   ├── LoginRequest.php
│   │       │   ├── RegisterPatientRequest.php
│   │       │   └── RegisterMedecinRequest.php
│   │       ├── Appointment/
│   │       │   └── StoreRendezVousRequest.php
│   │       ├── Teleconsultation/
│   │       │   └── StoreTeleconsultationRequest.php
│   │       └── Slot/
│   │           └── StoreSlotRequest.php
│   └── Models/
│       ├── Utilisateur.php
│       ├── Medecin.php
│       ├── Patient.php
│       ├── DossierMedical.php
│       ├── Region.php
│       ├── Specialite.php
│       ├── RendezVous.php
│       ├── Teleconsultation.php
│       ├── Facture.php
│       ├── Ordonnance.php
│       └── Message.php
├── bootstrap/
│   └── app.php
├── config/
│   ├── cors.php
│   └── sanctum.php
├── database/
│   ├── migrations/          (10 migrations)
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RegionSeeder.php
│       ├── SpecialiteSeeder.php
│       └── UtilisateurSeeder.php
└── routes/
    └── api.php
```

---

## 🌐 Endpoints API

> Toutes les routes sont préfixées par `/api`  
> Les routes protégées nécessitent le header :  
> `Authorization: Bearer {token}`

---

### 🔐 Authentification

| Méthode | Endpoint                     | Description                   | Auth |
|---------|------------------------------|-------------------------------|------|
| POST    | `/auth/register/patient`     | Inscription patient           | ❌   |
| POST    | `/auth/register/medecin`     | Inscription médecin           | ❌   |
| POST    | `/auth/login`                | Connexion                     | ❌   |
| POST    | `/auth/logout`               | Déconnexion                   | ✅   |
| GET     | `/auth/me`                   | Utilisateur connecté          | ✅   |
| PUT     | `/auth/profile`              | Modifier son profil           | ✅   |

#### POST `/auth/register/patient`
```json
{
  "nom": "Kamagate",
  "prenom": "Youssouf",
  "email": "patient@kibarasante.bf",
  "mot_de_passe": "password",
  "mot_de_passe_confirmation": "password",
  "telephone": "+22676000001",
  "date_naissance": "2002-01-01",
  "civilite": "M."
}
```

#### POST `/auth/register/medecin`
```json
{
  "nom": "Doe",
  "prenom": "John",
  "email": "dr.doe@kibarasante.bf",
  "mot_de_passe": "password",
  "mot_de_passe_confirmation": "password",
  "telephone": "+22670000001",
  "numero_ordre": "BF-MED-0001",
  "specialite_id": 1,
  "region_id": 1
}
```

#### POST `/auth/login`
```json
{
  "email": "patient@kibarasante.bf",
  "mot_de_passe": "password"
}
```

**Réponse :**
```json
{
  "utilisateur": { "id": 1, "nom": "Kamagate", "role": "patient", "..." },
  "token": "1|abc123..."
}
```

---

### 👨‍⚕️ Médecins (public)

| Méthode | Endpoint                           | Description                        | Auth |
|---------|------------------------------------|-------------------------------------|------|
| GET     | `/medecins`                        | Liste des médecins (filtres)        | ❌   |
| GET     | `/medecins/{id}`                   | Détail d'un médecin                 | ❌   |

**Filtres disponibles sur GET `/medecins` :**
```
?specialite_id=1
?region_id=2
?nom=Doe
```

---

### 👨‍⚕️ Médecin (connecté)

| Méthode | Endpoint                              | Description                          | Rôle    |
|---------|---------------------------------------|--------------------------------------|---------|
| GET     | `/medecin/dashboard`                  | Tableau de bord                      | medecin |
| GET     | `/medecin/disponibilites`             | Lire les disponibilités              | medecin |
| PUT     | `/medecin/disponibilites`             | Mettre à jour les disponibilités     | medecin |

---

### 📅 Rendez-vous

| Méthode | Endpoint                                    | Description                        | Rôle           |
|---------|---------------------------------------------|------------------------------------|----------------|
| GET     | `/rendez-vous`                              | Mes rendez-vous                    | patient/medecin|
| POST    | `/rendez-vous`                              | Prendre un rendez-vous             | patient        |
| GET     | `/rendez-vous/{id}`                         | Détail d'un rendez-vous            | patient/medecin|
| PATCH   | `/rendez-vous/{id}/confirmer`               | Confirmer                          | medecin        |
| PATCH   | `/rendez-vous/{id}/refuser`                 | Refuser                            | medecin        |
| PATCH   | `/rendez-vous/{id}/annuler`                 | Annuler                            | patient/medecin|

**Filtres GET `/rendez-vous` :**
```
?statut=en_attente
?statut=confirme
?statut=termine
```

**POST `/rendez-vous` :**
```json
{
  "medecin_id": 1,
  "date_heure": "2025-07-15 09:00:00",
  "motif": "Suivi hypertension"
}
```

---

### 🖥️ Téléconsultations

| Méthode | Endpoint                                          | Description                       | Rôle    |
|---------|---------------------------------------------------|-----------------------------------|---------|
| POST    | `/rendez-vous/{id}/teleconsultation`              | Démarrer la téléconsultation      | medecin |
| GET     | `/teleconsultations/{id}`                         | Détail de la téléconsultation     | les deux|
| PUT     | `/teleconsultations/{id}`                         | Sauvegarder diagnostic/ordonnance | medecin |
| POST    | `/teleconsultations/{id}/terminer`                | Terminer et générer la facture    | medecin |

**PUT `/teleconsultations/{id}` :**
```json
{
  "diagnostic": "Hypertension artérielle stade 1",
  "notes": "Patient sous surveillance",
  "conseils": "Réduire la consommation de sel",
  "montant": 5000,
  "ordonnances": [
    {
      "liste_medicaments": [
        {
          "nom": "Amlodipine",
          "dosage": "5mg",
          "duree": "30 jours",
          "instructions": "1 comprimé le matin"
        }
      ]
    }
  ]
}
```

---

### 💳 Factures

| Méthode | Endpoint                      | Description                    | Rôle    |
|---------|-------------------------------|--------------------------------|---------|
| GET     | `/factures`                   | Mes factures                   | patient |
| GET     | `/factures/{id}`              | Détail d'une facture           | patient |
| POST    | `/factures/{id}/payer`        | Payer via mobile money         | patient |

**POST `/factures/{id}/payer` :**
```json
{
  "telephone": "76123456",
  "mode_paiement": "orange"
}
```
> `mode_paiement` : `orange` | `moov` | `coris` | `sank`

---

### 📋 Dossier Médical

| Méthode | Endpoint                                       | Description                         | Rôle    |
|---------|------------------------------------------------|-------------------------------------|---------|
| GET     | `/dossier-medical`                             | Consulter son dossier               | patient |
| PUT     | `/dossier-medical`                             | Mettre à jour son dossier           | patient |
| GET     | `/medecin/patients/{patient}/dossier`          | Consulter le dossier d'un patient   | medecin |
| PUT     | `/medecin/patients/{patient}/dossier`          | Mettre à jour après consultation    | medecin |

**PUT `/dossier-medical` :**
```json
{
  "antecedents": "Hypertension familiale",
  "allergies": "Pénicilline",
  "taille": 175.0,
  "poids": 72.5,
  "groupe_sanguin": "O+",
  "maladies_chroniques": "Hypertension",
  "traitements_en_cours": "Amlodipine 5mg"
}
```

---

### 💬 Messagerie

| Méthode | Endpoint                         | Description                        | Auth |
|---------|----------------------------------|------------------------------------|------|
| GET     | `/messages`                      | Liste des conversations            | ✅   |
| GET     | `/messages/non-lus`              | Nombre de messages non lus         | ✅   |
| GET     | `/messages/{utilisateur_id}`     | Fil de discussion                  | ✅   |
| POST    | `/messages`                      | Envoyer un message                 | ✅   |

**POST `/messages` :**
```json
{
  "destinataire_id": 2,
  "contenu": "Bonjour docteur, j'ai des questions."
}
```

---

### 🛡️ Administration

> Toutes les routes admin requièrent le rôle `admin`.

| Méthode | Endpoint                                    | Description                      |
|---------|---------------------------------------------|----------------------------------|
| GET     | `/admin/stats`                              | Statistiques globales            |
| GET     | `/admin/medecins`                           | Liste des médecins               |
| PATCH   | `/admin/medecins/{id}/valider`              | Valider un médecin               |
| PATCH   | `/admin/medecins/{id}/suspendre`            | Suspendre un médecin             |
| DELETE  | `/admin/medecins/{id}`                      | Supprimer un médecin             |
| GET     | `/admin/patients`                           | Liste des patients               |
| PATCH   | `/admin/patients/{id}/suspendre`            | Suspendre un patient             |
| DELETE  | `/admin/patients/{id}`                      | Supprimer un patient             |
| GET     | `/admin/specialites`                        | Liste des spécialités            |
| POST    | `/admin/specialites`                        | Créer une spécialité             |
| PUT     | `/admin/specialites/{id}`                   | Modifier une spécialité          |
| DELETE  | `/admin/specialites/{id}`                   | Supprimer une spécialité         |
| GET     | `/admin/regions`                            | Liste des régions                |
| POST    | `/admin/regions`                            | Créer une région                 |
| PUT     | `/admin/regions/{id}`                       | Modifier une région              |
| DELETE  | `/admin/regions/{id}`                       | Supprimer une région             |

---

## 🗄️ Schéma de la base de données

```
utilisateurs          — table centrale d'authentification
  ├── medecins        — profil médecin (specialite, region, numero_ordre)
  └── patients        — profil patient (numero_dossier)
        └── dossier_medicaux   — antecedents, allergies, taille, poids…

rendez_vous           — lien patient ↔ médecin + date + statut
  └── teleconsultations        — lien_visio, diagnostic, notes, conseils
        ├── factures           — montant, mode_paiement, statut_paiement
        └── ordonnances        — liste_medicaments (JSON)

messages              — messagerie entre utilisateurs
specialites           — référentiel spécialités médicales
regions               — 13 régions du Burkina Faso
```

---

## 🔄 Flux principal

```
Patient prend RDV  →  Médecin confirme  →  Médecin démarre téléconsultation
  →  Diagnostic + Ordonnance sauvegardés  →  Téléconsultation terminée
  →  Facture générée automatiquement  →  Patient paie via mobile money
```

---

## 🧪 Tests rapides avec curl

```bash
# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"patient@medilink.bf","mot_de_passe":"password"}'

# Prendre un rendez-vous (avec le token récupéré)
curl -X POST http://localhost:8000/api/rendez-vous \
  -H "Authorization: Bearer {TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{"medecin_id":1,"date_heure":"2025-08-01 09:00:00","motif":"Consultation générale"}'
```
