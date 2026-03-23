#  Exercice Qileo- Gestion des Bénéficiaires

## Ce que j'ai fait :
- Création d'un bénéficiaire avec validation des données (IBAN unique, nom obligatoire).
- Modification du modèle `Beneficiary` pour protéger les attributs via `$fillable` afin de prévenir les injections.
- Utilisation de `FormRequest` pour gérer la validation des données de manière propre.
- Test unitaire pour vérifier la création d'un bénéficiaire.

## Décision technique :
- J'ai utilisé `FormRequest` pour centraliser la logique de validation et garder le contrôleur propre et léger.
- L'IBAN est validé comme unique pour éviter les doublons dans la base de données.

## Amélioration possible avec plus de temps :
- Ajouter un système d'authentification et une fonctionnalité de mise à jour pour les bénéficiaires existants. 
- Ajout de tests supplémentaires pour couvrir plus de cas d’erreurs.