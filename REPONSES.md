
## partie 3
1. Quel type de relation Eloquent avez-vous utilisé ?

Une relation One-to-Many (1 b luko eupp) entre Salle et Reservation : une salle peut avoir plusieurs réservations, mais chaque réservation appartient à une seule salle. Côté Sall aussi on a utilise hasMany(Reservation::class) parceque Salle ne porte aucune clé étrangère, elle "cherche" les réservations qui la référencent. Côté Reservation, on utilise belongsTo(Salle::class)parceke la table reservations porte physiquement la colonne salle_id, elle pointe directement vers sa salle.

2. Pourquoi déclarer $fillable ou $guarded ?

Pour se protéger du risque qu'un tableau de données non filtré (par exemple $_POST complet) puisse remplir n'importe quel champ du modèle lors d'un create par exemple. $fillable agit comme une liste blanche : seuls les champs listés peuvent être assignés en masse, tout le reste est ignoré  par Eloquent.

1. Pourquoi convertir active en booléen?

Parce que En MySQL, un type BOOLEAN est en réalité stocké comme TINYINT donc sans cast, Eloquent renverrait 1 ou 0 parfois une chaîne. Le cast 'active' => 'boolean' ca garantit qu'on manipule un vrai true ou false en PHP.

1. Pourquoi convertir les dates en objets ?

Sans cast, date_debut et date_fin seraient de simples chaînes de caractères ce qui empêcherait toute manipulation temporelle directe. 

## partie 4
1. Quelle différence existe entre migration et seeder ?

Une migration définit la structure de la base komm cree des tables ak yooyu  c'est le "contenant". Un seeder insère des données dans une structure déjà existante c'est le "contenu".

2. Pourquoi les données initiales doivent-elles être reproductibles ?

Pour que n'importe qui puisse cloner le projet et obtenir exactement le même jeu de données de depart.

3. Comment empêcher les doublons ?

En utilisant firstOrCreate ou updateOrCreate au lieu create : on definit une combinaison de champs qui identifie de façon unique.