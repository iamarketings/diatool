# Cahier des charges — Plateforme de gestion commerciale et opérationnelle (D-IA Tools)

## 1. Présentation du projet

### 1.1 Intitulé
Mise en place d’une plateforme web intégrée de gestion opérationnelle pour une structure de distribution (clients, facturation, encaissement, recouvrement), avec modules support (RH, stock, approvisionnement, portail client, reporting).

### 1.2 Finalité
Disposer d’un système unique permettant de piloter l’activité quotidienne, réduire les traitements manuels, améliorer la traçabilité métier et fiabiliser les décisions via des tableaux de suivi.

### 1.3 Contexte
Le besoin métier couvre un cycle complet :
- gestion des clients,
- émission des factures,
- encaissement en caisse,
- suivi des impayés et actions de recouvrement,
- gestion des ressources internes (RH, stock, achats),
- consultation client en self-service.

Ce cahier des charges formalise le besoin comme un projet produit complet (vision “comme si le projet n’était pas encore fait”).

---

## 2. Objectifs

### 2.1 Objectif principal
Mettre à disposition une application web centralisée permettant d’exécuter et suivre les opérations métier de bout en bout.

### 2.2 Objectifs spécifiques
- Standardiser les processus opérationnels entre services.
- Réduire les délais de traitement des opérations courantes.
- Améliorer le suivi des encaissements et des impayés.
- Fournir des rapports exploitables par la direction et les responsables.
- Offrir aux clients un espace de consultation et de réclamation.

### 2.3 Indicateurs de succès (KPI)
- Taux de factures générées dans les délais.
- Taux d’encaissement mensuel.
- Délai moyen de traitement d’une réclamation.
- Taux d’anomalies corrigées sous 48 h.
- Taux d’utilisation des modules par service.

---

## 3. Périmètre du projet

### 3.1 Périmètre fonctionnel inclus
1. **Gestion des clients** : création, modification, transfert, suivi du statut.
2. **Facturation** : préparation, génération, édition, suivi des états de facture.
3. **Caisse/Paiements** : saisie des paiements, soldes, reçus, rapports journaliers.
4. **Recouvrement** : suivi des impayés, actions terrain, remise en service.
5. **Relevé/Terrain** : saisie relevés, listes de passage, anomalies.
6. **Rôles et administration** : affectation des profils et accès fonctionnels.
7. **RH** : employeurs, affectations, paie globale et individuelle.
8. **Stock & Approvisionnement** : demandes, achats, entrées/sorties, transferts.
9. **Portail client** : consultation factures/paiements, réclamations.
10. **Reporting** : rapports journaliers, mensuels, annuels par module.

### 3.2 Hors périmètre
- Refonte technologique complète de l’application.
- Développement d’applications mobiles natives.
- Interfaçage avec des SI externes non validés par la maîtrise d’ouvrage.

---

## 4. Acteurs du projet

### 4.1 Maîtrise d’ouvrage (MOA)
- Direction générale
- Direction exploitation
- Direction financière

### 4.2 Utilisateurs métiers
- Agent clientèle
- Agent facturation
- Caissier
- Agent recouvrement
- Releveur
- RH
- Agent magasin / approvisionnement
- Superviseur / administrateur fonctionnel
- Client (portail)

### 4.3 Maîtrise d’œuvre (MOE)
- Équipe de développement
- Équipe support / maintenance
- Référents métier par module

---

## 5. Organisation en modules

| Module | But | Utilisateurs cibles |
|---|---|---|
| Gestion clients | Tenir le référentiel client à jour | Service clientèle |
| Facturation | Produire et suivre les factures | Facturation, supervision |
| Caisse | Encaisser et justifier les paiements | Caissiers, finance |
| Recouvrement | Réduire les créances impayées | Recouvrement |
| Relevé | Alimenter la facturation par consommation | Releveurs |
| RH | Gérer employés, services, paie | RH |
| Stock/Appro | Piloter achats et mouvements de stock | Magasin, achats |
| Portail client | Donner de l’autonomie au client | Clients |
| Reporting | Aider au pilotage et à la décision | Management |

---

## 6. Exigences fonctionnelles détaillées

## 6.1 Module Gestion Clients
### Besoins
- Créer un client avec identifiants métier (police/compteur).
- Mettre à jour les informations administratives.
- Gérer les changements (nom, transfert, situation contractuelle).
- Consulter/filtrer la base clients.

### Règles métier
- Un client est unique dans le référentiel.
- Toute modification importante doit laisser une trace opérationnelle.

### Entrées / sorties
- **Entrées** : données identité, localisation, catégorie client.
- **Sorties** : fiche client exploitable par facturation/caisse/recouvrement.

## 6.2 Module Facturation
### Besoins
- Lancer la facturation par période/zone/série.
- Calculer et générer les factures.
- Gérer les statuts de facture.
- Imprimer et exporter les listes de contrôle.

### Règles métier
- Une facture appartient à un client unique.
- Une facture suit un cycle de statut défini (ex. saisie → imprimée → payée/impayée).

### Entrées / sorties
- **Entrées** : relevés, paramètres tarifaires, période.
- **Sorties** : facture éditable, état de facturation, listes de suivi.

## 6.3 Module Caisse / Paiement
### Besoins
- Encaisser un montant total ou partiel.
- Mettre à jour le solde du client/facture.
- Délivrer un reçu de paiement.
- Produire le rapport de caisse journalier.

### Règles métier
- Un encaissement doit être relié à une facture ou à un compte client.
- Le total encaissé quotidien doit être consolidé par caisse et par agent.

### Entrées / sorties
- **Entrées** : référence facture/client, montant, date, agent.
- **Sorties** : reçu, écriture de paiement, état de caisse.

## 6.4 Module Recouvrement
### Besoins
- Identifier les clients en retard de paiement.
- Planifier et suivre les actions de recouvrement.
- Enregistrer les statuts de traitement (en cours, régularisé, etc.).
- Éditer des rapports de suivi du portefeuille impayé.

### Règles métier
- Le recouvrement ne concerne que les créances ouvertes.
- Les actions terrain doivent être historisées.

## 6.5 Module Relevé / Terrain
### Besoins
- Générer les listes de relevés à effectuer.
- Saisir les index et les anomalies terrain.
- Suivre les clients non relevés.

### Résultat attendu
- Données fiables pour la génération de factures.

## 6.6 Module RH
### Besoins
- Gérer les employés et les services.
- Gérer les affectations.
- Gérer la paie globale et individuelle.

### Résultat attendu
- Historique RH consolidé et pilotable.

## 6.7 Module Stock & Approvisionnement
### Besoins
- Créer les demandes d’approvisionnement.
- Gérer achats, commandes, réceptions.
- Gérer entrées/sorties et transferts de stock.
- Suivre les niveaux de stock et historiques de mouvement.

### Résultat attendu
- Disponibilité des produits et visibilité sur les flux.

## 6.8 Module Portail Client
### Besoins
- Connexion client.
- Consultation des factures et paiements.
- Dépôt de réclamations.
- Suivi de l’état de traitement des réclamations.

### Résultat attendu
- Meilleure relation client et baisse des sollicitations guichet.

## 6.9 Module Reporting
### Besoins
- Rapport journalier/mensuel/annuel.
- Synthèse par zone, agent, statut, module.
- Édition exportable pour usage direction.

### Résultat attendu
- Pilotage opérationnel et financier en temps réel différé.

---

## 7. Rôles et droits fonctionnels

| Rôle | Accès principal |
|---|---|
| Administrateur | Paramétrage global, rôles, supervision |
| Clientèle | Création/modification client |
| Facturation | Génération et suivi des factures |
| Caisse | Encaissement et rapports caisse |
| Recouvrement | Suivi impayés et actions terrain |
| Releveur | Saisie relevés et anomalies |
| RH | Gestion agents, affectations, paie |
| Stock/Appro | Flux d’approvisionnement et stock |
| Client | Consultation personnelle et réclamations |

Principe : chaque utilisateur voit uniquement les fonctions liées à son rôle.

---

## 8. Données de référence

### 8.1 Entités principales
- Client
- Utilisateur
- Rôle
- Facture
- Paiement
- Relevé
- Action de recouvrement
- Employé RH
- Produit stock
- Mouvement de stock
- Réclamation client

### 8.2 Exigences sur les données
- Unicité des identifiants métier.
- Cohérence entre modules (ex. facture ↔ paiement).
- Historisation des opérations clés.

---

## 9. Parcours utilisateurs (cas d’usage)

### 9.1 Parcours A — Facturation standard
1. Le releveur alimente les index.
2. L’agent facturation lance la génération par période.
3. Le superviseur valide les états produits.
4. Les factures sont disponibles pour consultation et impression.

### 9.2 Parcours B — Encaissement
1. Le caissier recherche un client/facture.
2. Le paiement est saisi et validé.
3. Le reçu est imprimé.
4. Le solde est recalculé automatiquement.

### 9.3 Parcours C — Recouvrement
1. L’agent recouvrement extrait les impayés.
2. Les actions terrain sont planifiées.
3. Le statut est mis à jour après action.
4. Les régularisations sont reflétées dans les rapports.

### 9.4 Parcours D — Portail client
1. Le client se connecte.
2. Il consulte ses factures.
3. Il soumet une réclamation.
4. Il suit l’évolution de son dossier.

---

## 10. Exigences non fonctionnelles

### 10.1 Ergonomie
- Interface web claire, adaptée à un usage bureautique quotidien.
- Navigation par menus métiers compréhensibles.

### 10.2 Performance
- Temps de réponse fluide sur écrans de consultation courante.
- Édition des rapports sans blocage des opérations essentielles.

### 10.3 Disponibilité et exploitation
- Application accessible pendant les horaires d’activité.
- Sauvegarde et restauration opérationnelles côté exploitation.

### 10.4 Maintenabilité
- Structuration modulaire.
- Documentation fonctionnelle et technique minimale à jour.

---

## 11. Livrables attendus

1. Spécifications fonctionnelles validées (ce document + annexes).
2. Matrice rôles/fonctionnalités.
3. Dictionnaire des données métier.
4. Jeux d’essai pour recette.
5. Plan de formation utilisateurs.
6. Guide d’exploitation (démarrage, sauvegarde, clôture journalière).
7. Plan de maintenance corrective/évolutive.

---

## 12. Plan de mise en œuvre (proposé)

| Phase | Contenu | Durée indicative |
|---|---|---|
| Cadrage | Validation périmètre, ateliers métier | 2 semaines |
| Conception | Spécifications détaillées par module | 3 semaines |
| Réalisation | Développements et ajustements | 6 à 10 semaines |
| Recette | Tests fonctionnels et corrections | 2 à 4 semaines |
| Déploiement | Mise en production et accompagnement | 1 à 2 semaines |

---

## 13. Stratégie de recette

### 13.1 Recette fonctionnelle
- Vérification de tous les parcours critiques.
- Vérification de la cohérence inter-modules.
- Validation des éditions et rapports clés.

### 13.2 Critères d’acceptation
Le projet est accepté si :
- Tous les modules du périmètre sont opérationnels.
- Les parcours critiques sont exécutables sans blocage.
- Les rapports attendus sont produits correctement.
- Les utilisateurs clés valident les scénarios métier.

---

## 14. Risques projet et points d’attention

- Qualité initiale des données historiques.
- Disponibilité des référents métier pendant la recette.
- Alignement inter-services sur les règles de gestion.
- Gestion du changement (adoption utilisateur).

Actions recommandées :
- Ateliers de validation hebdomadaires.
- Jeux d’essai réalistes par service.
- Formation courte ciblée par rôle.

---

## 15. Gouvernance et validation

### 15.1 Comités
- Comité de pilotage (hebdomadaire/bi-hebdomadaire).
- Comité opérationnel (suivi de sprint ou jalon).

### 15.2 Circuit de validation
1. Validation MOA du périmètre.
2. Validation des règles métier par responsables service.
3. Validation de recette par utilisateurs clés.
4. Go-live validé par direction opérationnelle.

---

## 16. Conclusion
Ce cahier des charges fournit une base projet claire, structurée et exploitable pour développer, stabiliser et faire évoluer la plateforme de gestion métier de manière progressive, avec une couverture complète des besoins opérationnels principaux.
