# Introduction aux tests unitaires avec Jest

Cours basé sur les exercices de ce projet : mise en place de Jest avec npm, puis un chapitre par fichier d'exercice.

---

## 1. C'est quoi un test unitaire ?

Un **test unitaire** vérifie qu'une **petite unité de code** (souvent une fonction) se comporte comme prévu.

```
Code à tester          Test
─────────────          ────
add.js          →      add.test.js
fonction add()         "add(2, 3) doit donner 5"
```

**Pourquoi tester ?**
- Détecter les bugs tôt
- Documenter le comportement attendu
- Modifier le code sans peur (les tests alertent si quelque chose casse)

**Règle d'or :** on teste le **comportement** (entrée → sortie), pas l'implémentation interne.

---

## 2. Jest — c'est quoi ?

**Jest** est un framework de test JavaScript créé par Meta (Facebook). Il permet d'écrire, lancer et afficher des tests unitaires sans configuration complexe.

**Pourquoi Jest pour ce cours ?**
- **Zéro config** : Jest trouve automatiquement les fichiers `*.test.js`
- **Syntaxe simple** : `describe`, `it`, `expect`
- **Rapide** : exécute tous les tests en une commande
- **Messages clairs** : affiche « attendu » vs « reçu » en cas d'échec
- **Intégré à Node.js** : fonctionne avec `require()` et `module.exports`

**Alternatives** (pour info) : Mocha, Vitest, Jasmine. Ce projet utilise Jest.

---

## 3. Mise en place — npm et `package.json`

Avant de tester, le projet doit déclarer Jest comme **dépendance de développement**.

### Les fichiers du projet

| Fichier / dossier | Rôle |
|-------------------|------|
| `package.json` | Fiche d'identité du projet + liste des packages + scripts |
| `package-lock.json` | Verrouille les versions exactes installées (généré automatiquement) |
| `node_modules/` | Dossier où npm installe Jest et ses dépendances (ne pas modifier à la main) |
| `*.test.js` | Fichiers de tests lus par Jest |

### Créer le projet depuis zéro

```bash
# 1. Créer le dossier et s'y placer
mkdir test_unitaire_intro
cd test_unitaire_intro

# 2. Initialiser npm (crée package.json)
npm init -y

# 3. Installer Jest en dépendance de DEV (pas en production)
npm install jest --save-dev
```

La commande `npm install jest --save-dev` :
- télécharge Jest dans `node_modules/`
- ajoute `"jest"` dans `devDependencies` du `package.json`
- met à jour `package-lock.json`

### `devDependencies` vs `dependencies`

| Type | Usage |
|------|--------|
| `dependencies` | Packages nécessaires pour **faire tourner** l'app en production |
| `devDependencies` | Packages utiles uniquement en **développement** (tests, outils) |

Jest est un outil de test → il va dans **`devDependencies`**, pas dans `dependencies`.

### Le `package.json` de ce projet

```json
{
  "name": "test_unitaire_intro",
  "version": "1.0.0",
  "scripts": {
    "test": "jest"
  },
  "devDependencies": {
    "jest": "^30.4.2"
  }
}
```

**Détail des champs importants :**

- **`name`** — nom du projet (utilisé par npm)
- **`scripts.test`** — raccourci : quand tu tapes `npm test`, npm exécute `jest`
- **`devDependencies.jest`** — version de Jest installée (`^30.4.2` = version 30.x compatible)

### Ajouter le script `test` à la main

Si `package.json` existe déjà sans script, ajoute :

```json
"scripts": {
  "test": "jest"
}
```

Puis lance :

```bash
npm test
```

Équivalent direct (sans passer par le script) :

```bash
npx jest
```

`npx` exécute Jest depuis `node_modules` sans installation globale.

### Convention de nommage des fichiers de test

Jest détecte automatiquement :
- `nom.test.js` → ex. `add.test.js`, `divide.test.js`
- `nom.spec.js` → variante acceptée

**Règle du projet :** un fichier source (`add.js`) + un fichier test (`add.test.js`) au même niveau.

### Pas de `jest.config.js` ici

Ce projet n'a **pas** de fichier de configuration Jest. Les réglages par défaut suffisent :
- environnement **Node.js**
- recherche des fichiers `*.test.js` à la racine
- pas de transpilation Babel nécessaire (JavaScript pur)

Pour un projet plus avancé, on pourrait ajouter un `jest.config.js` — pas besoin pour cette intro.

### Cloner / récupérer le projet

Si le dépôt existe déjà avec `package.json` mais sans `node_modules/` :

```bash
npm install    # lit package.json et installe tout (dont Jest)
npm test       # vérifie que tout fonctionne
```

---

## 4. Lancer les tests

```bash
npm test              # tous les tests
npm test -- add       # uniquement add.test.js
npm test -- discount  # uniquement discount.test.js
```

**Résultat dans le terminal :**

```
Test Suites: 5 passed, 5 total
Tests:       20 passed, 20 total
```

| Symbole | Signification |
|---------|---------------|
| ✓ vert | Test réussi |
| ✗ rouge | Test échoué — Jest affiche **Expected** (attendu) et **Received** (reçu) |

---

## 5. Anatomie d'un test Jest

### Structure de base

```javascript
const maFonction = require("./monFichier");

it("décrit ce qu'on teste", () => {
    const result = maFonction(entree);
    expect(result).toBe(valeurAttendue);
});
```

| Mot-clé | Rôle |
|---------|------|
| `require()` | Importe la fonction depuis un autre fichier |
| `it()` ou `test()` | Définit **un** test |
| `describe()` | **Regroupe** plusieurs tests d'une même fonction |
| `expect(valeur)` | « Je vérifie cette valeur » |
| `.toBe(x)` | « Elle doit être strictement égale à x » (`===`) |

### Exporter / importer (obligatoire)

**Dans le fichier source** (`add.js`) :
```javascript
function add(a, b) { return a + b; }
module.exports = add;
```

**Dans le fichier test** (`add.test.js`) :
```javascript
const add = require("./add");
```

Sans `module.exports`, `require()` ne récupère pas la fonction → erreur `is not a function`.

---

## 6. Les 3 types de cas à tester

| Type | Définition | Exemple |
|------|------------|---------|
| **Nominal** | Comportement normal, cas courant | `add(2, 3)` → `5` |
| **Limite** | Valeur à la frontière d'une règle | `divide(10, 0)`, âge = 18, panier = 50 € |
| **Erreur** | Entrée invalide, action interdite | division par 0, code promo inconnu |

Chaque exercice du projet illustre au moins un de ces cas.

---

## Chapitre 1 — `add` : premier test

**Fichiers :** `add.js` / `add.test.js`

Fonction simple : addition de deux nombres.

```javascript
expect(add(2, 3)).toBe(5);
```

**À retenir :**
- Un test = une assertion claire
- `describe()` regroupe les variantes (positifs, négatifs, zéro…)
- Le nom du test (`it("...")`) doit décrire le comportement attendu

**Cas à couvrir :**
- Nominal : deux positifs
- Limite : un opérande à 0
- Variantes : deux négatifs, positif + négatif

---

## Chapitre 2 — `multiply` : répéter la structure

**Fichiers :** `multiply.js` / `multiply.test.js`

Même logique que `add`, avec `describe()` et plusieurs `it()`.

```javascript
expect(multiply(3, 5)).toBe(15);
expect(multiply(0, 6)).toBe(0);    // propriété du zéro
expect(multiply(-3, -6)).toBe(18); // deux négatifs → positif
```

---

## Chapitre 3 — `divide` : tester une erreur avec `toThrow`

**Fichiers :** `divide.js` / `divide.test.js`

Quand une fonction **lance une exception** (`throw`), on ne peut pas faire :

```javascript
// ❌ FAUX — l'erreur est levée avant que Jest la capture
expect(divide(10, 0)).toThrow("...");
```

Il faut envelopper l'appel dans une **fonction fléchée** :

```javascript
// ✅ CORRECT
expect(() => divide(10, 0)).toThrow("division par 0 impossible");
```

**Pourquoi ?** `toThrow()` exécute la fonction elle-même pour attraper l'erreur au moment de l'appel.

| Cas | Test |
|-----|------|
| Nominal | `divide(10, 2)` → `5` |
| Erreur | `divide(10, 0)` → throw |

---

## Chapitre 4 — `isAdulte` : booléens et cas limites

**Fichiers :** `isAdult.js` / `isAdulte.test.js`

Fonction qui retourne `true` ou `false`.

```javascript
expect(isAdulte(30)).toBe(true);
expect(isAdulte(18)).toBe(true);   // cas limite : pile 18 ans
expect(isAdulte(14)).toBe(false);
```

**Cas limite** = tester la frontière exacte de la règle (ici 18 ans).

---

## Chapitre 5 — `getUser` : matchers sur les objets

**Fichiers :** `getUser.js` / `getUser.test.js`

Quand la fonction retourne un **objet**, on utilise d'autres matchers :

| Matcher | Usage | Exemple |
|---------|-------|---------|
| `toEqual()` | Compare un objet entier (profondeur) | `expect(getUser(1)).toEqual({ nom: 'toto', ... })` |
| `toBe()` | Valeur primitive (`===`) | `expect(getUser(1).age).toBe(33)` |
| `toBeNull()` | Vérifie `null` | `expect(getUser()).toBeNull()` |
| `toContain()` | Sous-chaîne dans un texte | `expect(getUser(1).nom).toContain('to')` |
| `toBeGreaterThan()` | Comparaison numérique | `expect(getUser(1).age).toBeGreaterThan(17)` |

**`toBe` vs `toEqual` :**
- `toBe` → nombres, booléens, chaînes courtes
- `toEqual` → objets et tableaux (compare le contenu, pas la référence mémoire)

---

## Chapitre 6 — `hello` : dépendance à la date

**Fichiers :** `hello.js` / `hello.test.js`

La fonction utilise `new Date().getHours()` → le résultat **change selon l'heure réelle**.

**Problème :** un test fixe comme `expect(hello("toto")).toBe("bonjour toto !")` échoue le soir.

**Solution avancée (mock) :** simuler l'heure avec `jest.spyOn` :

```javascript
jest.spyOn(global, "Date").mockImplementation(() => ({
    getHours: () => 10
}));
expect(hello("toto")).toBe("bonjour toto !");
jest.restoreAllMocks();
```

**Alternative simple (sans mock) :** calculer l'attendu avec la même règle que la fonction :

```javascript
const heure = new Date().getHours();
const attendu = heure < 18 ? "bonjour toto !" : "bonsoir toto !";
expect(hello("toto")).toBe(attendu);
```

| Cas | Heure | Résultat |
|-----|-------|----------|
| Nominal | 10h | `bonjour toto !` |
| Nominal | 22h | `bonsoir tata !` |
| Limite | 18h pile | `bonsoir` (car `18 < 18` est faux) |
| Erreur | — | aucun (pas de `throw`) |

---

## Chapitre 7 — `getDiscount` : logique métier + erreur

**Fichiers :** `discount.js` / `discount.test.js`

```javascript
expect(getDiscount("promo10", 100)).toBe(90);   // -10 %
expect(getDiscount("promo20", 100)).toBe(80);   // -20 %
expect(() => getDiscount("bidon", 100)).toThrow("Code promo invalide");
```

**Pièges fréquents :**
1. Oublier `module.exports = getDiscount`
2. Importer sous le mauvais nom (`discount` vs `getDiscount`)
3. Comparer `0.9` au lieu du **prix final** (`90`)
4. Appeler `hello()` ou `getDiscount()` **dans** `toBe()` au lieu de passer une chaîne/nombre

---

## Chapitre 8 — `calculateShipping` : tout combiner

**Fichiers :** `calculateShipping.js` / `calculateShipping.test.js`

Fonction avec plusieurs règles :
- `count > 50` → livraison gratuite (0 €)
- samedi (6) ou dimanche (0) → gratuit
- sinon → 5 €
- `count < 0` → erreur

| Cas | Entrée | Jour (mock) | Attendu |
|-----|--------|-------------|---------|
| Nominal | 30 € | jeudi (4) | `5` |
| Nominal | 60 € | — | `0` (gratuit > 50) |
| Nominal | 30 € | samedi (6) | `0` |
| Nominal | 30 € | dimanche (0) | `0` |
| Limite | 51 € | — | `0` (> 50) |
| Limite | 50 € | jour ouvré | `5` (50 n'est pas > 50) |
| Erreur | -1 € | — | `throw "prix négatif"` |

Mock du jour de la semaine :
```javascript
jest.spyOn(global, "Date").mockImplementation(() => ({
    getDay: () => 4   // 0=dim, 1=lun, … 6=sam
}));
```

---

## 7. Récapitulatif des matchers Jest

| Matcher | Quand l'utiliser |
|---------|------------------|
| `.toBe(v)` | Égalité stricte : nombre, booléen, chaîne |
| `.toEqual(obj)` | Objet ou tableau complet |
| `.toBeNull()` | Résultat = `null` |
| `.toBe(true)` / `.toBe(false)` | Booléens |
| `.toContain(str)` | Texte contient une sous-chaîne |
| `.toBeGreaterThan(n)` | Nombre strictement supérieur |
| `.toThrow(msg)` | Fonction qui lève une erreur (avec `() => fn()`) |

---

## 8. Bonnes pratiques

1. **Un test, une idée** — ne pas tout mélanger dans un seul `it()`
2. **Nom explicite** — `it("retourne 0 pour un panier de 60 euros")` plutôt que `it("test 1")`
3. **AAA** — Arrange (préparer) → Act (exécuter) → Assert (vérifier)
4. **Tester les 3 types** — nominal, limite, erreur quand c'est pertinent
5. **Ne pas tester le hasard** — mocker `Date` si le résultat dépend de l'heure
6. **Toujours exporter** — `module.exports = maFonction`

### Modèle AAA

```javascript
it("promo10 : 100 devient 90", () => {
    // Arrange — rien à préparer ici
    // Act — exécution directe dans expect
    // Assert
    expect(getDiscount("promo10", 100)).toBe(90);
});
```

---

## 9. Erreurs fréquentes et solutions

| Erreur | Cause | Solution |
|--------|-------|----------|
| `is not a function` | Pas de `module.exports` ou mauvais import | `module.exports = fn` + `const fn = require("./fichier")` |
| `ReferenceError: x is not defined` | Variable jamais déclarée | Déclarer ou utiliser le bon nom d'import |
| `Expected X Received Y` | Mauvaise valeur attendue | Recalculer le résultat à la main |
| Test qui passe le matin, échoue le soir | Dépendance à `Date` | Mock ou calcul dynamique de l'attendu |
| `toThrow` ne capture pas l'erreur | Appel direct sans `() =>` | `expect(() => fn()).toThrow(...)` |

---

## 10. Parcours recommandé

```
0. Setup        → npm init, npm install jest --save-dev, script "test" dans package.json
1. add          → it, expect, toBe, describe
2. multiply     → répétition, plusieurs cas
3. divide       → toThrow, cas erreur
4. isAdulte     → booléens, cas limite
5. getUser      → toEqual, toBeNull, toContain…
6. hello        → Date, nominal / limite
7. discount     → logique métier + erreur
8. calculateShipping → tout combiner
```

---

## 11. Pour aller plus loin

- [Documentation Jest](https://jestjs.io/fr/docs/getting-started)
- Tester des fonctions **asynchrones** (`async/await`, `resolves`)
- **Couverture de code** : `npx jest --coverage`
- Tests d'intégration vs tests unitaires (ce cours = unitaires uniquement)

---

*Bonne pratique : lance `npm test` après chaque exercice pour valider ton travail.*
