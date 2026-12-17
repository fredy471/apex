
# Apex — Gestion d'un centre de formation

**Apex** est une application web conçue pour faciliter la gestion d'un centre de formation. Elle permet de centraliser les formations, les sessions, les inscriptions, les apprenants, les formateurs ainsi que le suivi pédagogique et les paiements.

Le projet vise à simplifier les opérations administratives et à améliorer le suivi du parcours des apprenants au sein du centre.

## Fonctionnalités

- **Gestion des formations :** création, consultation, modification et administration des formations.
- **Gestion des sessions :** organisation des sessions de formation et suivi de leur statut.
- **Gestion des apprenants :** administration des apprenants et suivi de leurs inscriptions.
- **Gestion des formateurs :** gestion des formateurs et de leurs sessions.
- **Demandes d'inscription :** soumission, consultation et traitement des demandes d'inscription.
- **Suivi des présences :** enregistrement et gestion des présences des apprenants pendant les séances.
- **Évaluations :** création des évaluations et saisie des résultats des apprenants.
- **Paiement en ligne :** intégration de FedaPay pour le traitement des paiements électroniques.
- **Gestion des rôles :** espaces dédiés aux administrateurs, formateurs et apprenants.
- **Génération de documents PDF :** génération de documents à partir des fonctionnalités de l'application.

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| Laravel 13 | Framework backend et logique métier |
| PHP 8.3+ | Langage de programmation backend |
| Blade | Templates de l'interface utilisateur |
| Alpine.js | Interactions dynamiques côté interface |
| Tailwind CSS | Mise en forme et conception de l'interface |
| Spatie Laravel Permission | Gestion des rôles et permissions |
| FedaPay | Intégration du paiement en ligne |
| Laravel DomPDF | Génération de documents PDF |
| Pest | Tests automatisés |

## Paiement en ligne

Apex intègre **FedaPay** pour prendre en charge le parcours de paiement électronique des apprenants.

L'application permet d'initier des paiements et de suivre leur état à travers les mécanismes de retour et de webhook. Un processus de réconciliation des paiements en attente est également prévu afin de vérifier leur statut.

L'intégration doit être utilisée avec les identifiants adaptés à l'environnement de test ou de production.

## Objectifs du projet

- Digitaliser la gestion d'un centre de formation.
- Centraliser les informations relatives aux formations, sessions, apprenants et formateurs.
- Faciliter le traitement des demandes d'inscription.
- Améliorer le suivi pédagogique des apprenants.
- Assurer une meilleure gestion des présences et des évaluations.
- Explorer et intégrer le paiement électronique.
- Concevoir une application organisée autour de rôles et de permissions.

## Statut du projet

Projet de développement web visant à digitaliser les opérations d'un centre de formation, avec une gestion centralisée, un suivi pédagogique et une intégration de paiement électronique.

## Auteur

**BEHANZIN Fredy**

- GitHub : [@fredy471](https://github.com/fredy471)
