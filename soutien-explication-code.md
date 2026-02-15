# Soutien PHP — Explication des 9 exercices

---

## Exercice 1 : Le Compteur de Mots

```php
$article = "Le développement web est une discipline...";

$nombreCaracteres = strlen($article);
$nombreMots = str_word_count($article);

echo $article;
echo "Cet article contient $nombreCaracteres caractères et $nombreMots mots.";
```

### Ce que fait le code

**`$article`** est une variable de type **string** (chaîne de caractères). On lui assigne un texte entre guillemets doubles.

**`strlen($article)`** est une fonction native PHP qui compte le nombre de caractères dans une chaîne, espaces et ponctuation compris. Elle retourne un entier.

**`str_word_count($article)`** est une fonction native PHP qui compte le nombre de mots dans une chaîne. Elle retourne également un entier.

**`echo`** permet d'afficher du contenu. Quand on écrit `echo "... $variable ..."`, PHP remplace automatiquement `$variable` par sa valeur — c'est ce qu'on appelle l'**interpolation de variables**. Ça ne fonctionne qu'avec les guillemets doubles, pas les guillemets simples.

---

## Exercice 2 : Le Panier d'Achats Simplifié

```php
$panier = ["Pomme", "Banane", "Orange"];

foreach ($panier as $produit) {
    echo $produit . "\n";
}

$panier[] = "Fraise";

foreach ($panier as $produit) {
    echo $produit . "\n";
}
```

### Ce que fait le code

**`$panier = [...]`** crée un **tableau indexé** : chaque élément est automatiquement numéroté à partir de 0 (Pomme = index 0, Banane = index 1, Orange = index 2).

**`foreach ($panier as $produit)`** est une boucle qui parcourt chaque élément du tableau. À chaque tour, l'élément courant est mis dans `$produit`. La boucle s'arrête quand tous les éléments ont été parcourus.

**`echo $produit . "\n"`** affiche le produit suivi d'un retour à la ligne. Le `.` est l'opérateur de **concaténation** en PHP — il colle deux chaînes ensemble. `\n` est le caractère de retour à la ligne.

**`$panier[] = "Fraise"`** ajoute un élément à la fin du tableau. PHP lui attribue automatiquement l'index suivant (ici, index 3).

---

## Exercice 3 : Le Dictionnaire (Tableaux Associatifs)

```php
$dictionnaire = [
    "Bonjour"   => "Hello",
    "Au revoir" => "Goodbye",
    "Merci"     => "Thank you",
];

echo $dictionnaire["Bonjour"];

$dictionnaire["S'il vous plaît"] = "Please";

foreach ($dictionnaire as $francais => $anglais) {
    echo "$francais => $anglais\n";
}
```

### Ce que fait le code

Un **tableau associatif** fonctionne comme un dictionnaire réel : chaque valeur est associée à une **clé** (ici, le mot français). La syntaxe `"clé" => "valeur"` définit cette association.

**`$dictionnaire["Bonjour"]`** accède directement à la valeur associée à la clé `"Bonjour"`. Si la clé n'existait pas, PHP retournerait `NULL`.

**`$dictionnaire["S'il vous plaît"] = "Please"`** ajoute une nouvelle paire clé-valeur. Si la clé existait déjà, cela remplacerait la valeur existante.

**`foreach ($dictionnaire as $francais => $anglais)`** parcourt le tableau associatif. À chaque tour, `$francais` contient la clé et `$anglais` contient la valeur correspondante.

---

## Exercice 4 : La Calculatrice Simple (Fonctions)

```php
function addition($a, $b) {
    return $a + $b;
}

function soustraction($a, $b) {
    return $a - $b;
}

$resultatAddition    = addition(15, 8);
$resultatSoustraction = soustraction(15, 8);

echo "15 + 8 = $resultatAddition\n";
echo "15 - 8 = $resultatSoustraction\n";
```

### Ce que fait le code

**`function addition($a, $b)`** déclare une fonction nommée `addition` qui attend deux **paramètres** : `$a` et `$b`. Ces paramètres sont des variables locales, elles n't existent que dans la fonction.

**`return $a + $b`** calcule la somme et **retourne** le résultat à l'endroit où la fonction a été appelée. Sans `return`, la fonction ne renvoie rien (`NULL`).

**`$resultatAddition = addition(15, 8)`** appelle la fonction avec les **arguments** 15 et 8 (15 → `$a`, 8 → `$b`), puis stocke le résultat retourné dans `$resultatAddition`.

> **Différence paramètres / arguments :** les paramètres sont les noms dans la définition de la fonction (`$a`, `$b`), les arguments sont les valeurs réelles passées lors de l'appel (`15`, `8`).

---

## Exercice 5 : Le Validateur d'Âge (Conditions If/Else)

```php
$age = 20;

if ($age >= 18) {
    echo "Vous êtes majeur.";
} else {
    echo "Vous êtes mineur.";
}
```

### Ce que fait le code

**`if ($age >= 18)`** évalue une **condition booléenne**. Si elle est vraie (`true`), le bloc entre les premières accolades s'exécute. Sinon, c'est le bloc `else` qui s'exécute.

**`>=`** est un **opérateur de comparaison** qui signifie "supérieur ou égal à". Les autres opérateurs courants sont `==` (égal), `!=` (différent), `>` (supérieur), `<` (inférieur), `<=` (inférieur ou égal).

> **Attention :** `=` sert à **assigner** une valeur (`$age = 20`), tandis que `==` sert à **comparer** (`$age == 18`). C'est une erreur classique en PHP !

---

## Exercice 6 : La Table de Multiplication (Boucle For)

```php
$nombre = 7;

for ($i = 1; $i <= 10; $i++) {
    $resultat = $nombre * $i;
    echo "$nombre * $i = $resultat\n";
}
```

### Ce que fait le code

**`for ($i = 1; $i <= 10; $i++)`** est une boucle `for` qui contient 3 parties séparées par des `;` :

- `$i = 1` : **initialisation** — on crée une variable compteur `$i` et on la démarre à 1.
- `$i <= 10` : **condition** — tant que cette condition est vraie, la boucle continue.
- `$i++` : **incrément** — à la fin de chaque tour, on ajoute 1 à `$i`. C'est un raccourci pour `$i = $i + 1`.

À chaque tour, `$i` vaut successivement 1, 2, 3... jusqu'à 10. Quand `$i` atteint 11, la condition `$i <= 10` devient fausse et la boucle s'arrête.

**`$nombre * $i`** calcule le produit. `*` est l'opérateur de multiplication.

---

## Exercice 7 : Le Formulaire de Nom (GET)

### exercice7.php (le formulaire)

```html
<form action="traitement_nom.php" method="GET">
    <input type="text" id="nom" name="nom">
    <button type="submit">Envoyer</button>
</form>
```

### traitement_nom.php (le traitement)

```php
$nom = $_GET['nom'] ?? 'inconnu';
echo "Bonjour, $nom !";
```

### Ce que fait le code

**`method="GET"`** envoie les données du formulaire dans l'**URL**. Par exemple : `traitement_nom.php?nom=Dupont`. C'est visible dans la barre d'adresse du navigateur.

**`name="nom"`** sur l'input est crucial : c'est ce nom qui devient la clé dans le tableau `$_GET`. Si `name="prenom"`, on accéderait avec `$_GET['prenom']`.

**`$_GET`** est une **superglobale** PHP : un tableau automatiquement rempli par PHP avec les données envoyées via l'URL. Elle est accessible partout dans le code sans avoir besoin de la déclarer.

**`?? 'inconnu'`** est l'**opérateur null coalescent**. Il dit : "si `$_GET['nom']` n'existe pas (ou est `null`), utilise `'inconnu'` à la place". Cela évite une erreur si quelqu'un accède à la page sans passer par le formulaire.

> **GET vs POST :** GET affiche les données dans l'URL (pratique pour partager un lien, mais les données sont visibles). POST envoie les données dans le corps de la requête HTTP (invisible dans l'URL, plus sécurisé pour les données sensibles).

---

## Exercice 8 : Le Formulaire d'Email (POST)

```php
// Dans traitement_email.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    echo "<p>Votre adresse email est : <strong>$email</strong></p>";
}
```

### Ce que fait le code

**`method="POST"`** envoie les données dans le corps de la requête HTTP, invisibles dans l'URL. Adapté pour les données sensibles (mots de passe, emails...).

**`$_POST`** est la superglobale équivalente à `$_GET` pour les formulaires en méthode POST.

**`$_SERVER['REQUEST_METHOD']`** est une superglobale qui contient la méthode HTTP utilisée (`'GET'` ou `'POST'`). On vérifie si la méthode est POST avant de traiter les données, car la page sert à la fois à afficher le formulaire ET à traiter les données — on ne veut pas exécuter le traitement si la page est juste ouverte sans soumission.

**`===`** est l'opérateur de **comparaison stricte** : il vérifie à la fois la valeur ET le type. Préférable à `==` pour éviter des comportements inattendus.

---

## Exercice 9 : Le Gestionnaire de Liste de Courses

```php
$courses = [
    "Pommes" => 3,
    "Lait"   => 1,
    "Pain"   => 2,
];

function afficherCourses($courses) {
    foreach ($courses as $article => $quantite) {
        echo "- $article : $quantite\n";
    }
}

function ajouterCourse($courses, $article, $quantite) {
    if (isset($courses[$article])) {
        $courses[$article] += $quantite;
    } else {
        $courses[$article] = $quantite;
    }
    return $courses;
}

afficherCourses($courses);
$courses = ajouterCourse($courses, "Oeufs", 6);
$courses = ajouterCourse($courses, "Lait", 2);
afficherCourses($courses);
```

### Ce que fait le code

**`afficherCourses($courses)`** prend le tableau en paramètre et le parcourt avec `foreach` pour afficher chaque paire article/quantité. Elle n'a pas besoin de `return` car elle ne fait qu'afficher.

**`isset($courses[$article])`** vérifie si la clé `$article` existe déjà dans le tableau. Elle retourne `true` si la clé existe et que sa valeur n'est pas `null`, `false` sinon.

**`$courses[$article] += $quantite`** est un raccourci pour `$courses[$article] = $courses[$article] + $quantite`. Si l'article existe, on ajoute la quantité à l'existante.

**`return $courses`** est indispensable ici ! En PHP, les tableaux sont passés **par valeur** aux fonctions : la fonction travaille sur une copie du tableau, pas sur l'original. Sans `return`, les modifications seraient perdues. C'est pourquoi on écrit `$courses = ajouterCourse($courses, ...)` pour récupérer le tableau modifié.

> **Par valeur vs par référence :** Par défaut en PHP, quand on passe une variable à une fonction, la fonction reçoit une copie. Pour modifier l'original directement, on peut passer par référence avec `&` : `function ajouterCourse(&$courses, ...)` — mais la bonne pratique reste d'utiliser `return`.

---

## Récapitulatif des concepts clés

| Concept | Syntaxe | Exercice(s) |
|---|---|---|
| Variable | `$nom = valeur` | Tous |
| Affichage | `echo "texte $var"` | 1, 2, 3... |
| Tableau indexé | `["a", "b", "c"]` | 2 |
| Tableau associatif | `["clé" => "valeur"]` | 3, 9 |
| Fonction | `function nom($param) { return ... }` | 4, 9 |
| Condition | `if (...) { } else { }` | 5, 9 |
| Boucle for | `for ($i = 0; $i < n; $i++)` | 6 |
| Boucle foreach | `foreach ($tab as $val)` | 2, 3, 9 |
| Formulaire GET | `$_GET['nom']` | 7 |
| Formulaire POST | `$_POST['nom']` | 8 |
| Null coalescent | `$var ?? 'défaut'` | 7, 8 |
| isset() | `isset($tableau['clé'])` | 9 |
