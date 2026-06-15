/*
# Create participations table — Bavaria Promotion Campaign

## Purpose
Stores consumer participation entries for the Bavaria beer promotional campaign.
Each row represents one consumer who filled out the participation form.

## New Table: `participations`
| Column          | Type      | Description                                      |
|-----------------|-----------|--------------------------------------------------|
| id              | uuid      | Primary key, auto-generated                      |
| prenom          | text      | Participant's first name                         |
| nom             | text      | Participant's last name                          |
| sexe            | text      | Gender (Homme / Femme / Autre)                   |
| age             | integer   | Participant's age                                |
| saveur          | text      | Bavaria flavor tasted                            |
| feedback        | text      | Consumer feedback / comment                      |
| achat           | boolean   | Whether the participant purchased the product    |
| created_at      | timestamptz | Submission timestamp                           |

## Security
- RLS enabled.
- Public (anon + authenticated) can INSERT — open participation form, no login required.
- Only authenticated users (admins) can SELECT — protects personal data.
*/

CREATE TABLE IF NOT EXISTS participations (
  id          uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  prenom      text NOT NULL,
  nom         text NOT NULL,
  sexe        text NOT NULL,
  age         integer NOT NULL,
  saveur      text NOT NULL,
  feedback    text,
  achat       boolean NOT NULL DEFAULT false,
  created_at  timestamptz DEFAULT now()
);

ALTER TABLE participations ENABLE ROW LEVEL SECURITY;

DROP POLICY IF EXISTS "anon_insert_participations" ON participations;
CREATE POLICY "anon_insert_participations" ON participations FOR INSERT
TO anon, authenticated WITH CHECK (true);

DROP POLICY IF EXISTS "auth_select_participations" ON participations;
CREATE POLICY "auth_select_participations" ON participations FOR SELECT
TO authenticated USING (true);
