# 🚀 Démarrage Rapide

## Étape 1 : Cloner le Repo

```bash
git clone https://github.com/Is-2m/Workshop-OOP-.git
cd Workshop-OOP-
```

---

## Étape 2 : Créer VOTRE Repo sur GitHub

1. Va sur [github.com](https://github.com)
2. Clique sur le bouton **"New"** (ou "+" en haut à droite)
3. Nomme ton repo : `workshop-oop-php`
4. **N'initialise PAS avec README, .gitignore ou license**
5. Crée le repo
6. **Copie l'URL de ton repo** (elle ressemble à `https://github.com/ton-username/workshop-oop-php.git`)

---

## Étape 3 : Changer l'Origine Git

⚠️ **Important** : Sinon tu vas essayer de push vers MON repo et ça va échouer !

```bash
# Supprime l'origine actuelle (mon repo)
git remote remove origin

# Ajoute TON repo comme nouvelle origine
git remote add origin https://github.com/TON-USERNAME/workshop-oop-php.git

# Vérifie que c'est bien ton repo
git remote -v
# Tu devrais voir TON URL, pas la mienne
```

---

## Étape 4 : Comprendre Ce Que Tu Dois Faire

Tu as 3 fichiers PHP :
- **Content.php** - Classe abstraite (vide, à compléter)
- **Article.php** - Classe concrète (vide, à compléter)  
- **index.php** - Tests (déjà fait, prêt à lancer)

**Ta mission** : Compléter Content.php et Article.php pour que index.php fonctionne sans erreur.

---

## Étape 5 : Voir les Erreurs

```bash
php index.php
```

**Tu vas voir plein d'erreurs PHP** - c'est NORMAL ! 🎯

Ces erreurs te disent exactement ce qui manque. Exemple :
```
Fatal error: Class 'Content' not found in Article.php
```
→ Tu dois créer la classe Content dans Content.php

```
Fatal error: Class Article contains 2 abstract methods and must therefore be declared abstract
```
→ Tu dois implémenter les méthodes abstraites `publish()` et `getType()`

---

## Étape 6 : Compléter le Code

### Commence par `Content.php`
1. Déclare la classe abstraite
2. Ajoute les propriétés protected
3. Crée le constructeur
4. Crée les getters
5. Crée `getFormattedDate()`
6. Déclare les méthodes abstraites

Lance `php index.php` → Tu verras de nouvelles erreurs qui te guident vers Article.php

### Continue avec `Article.php`
1. Hérite de Content avec `extends`
2. Ajoute les propriétés privées + statique
3. Crée le constructeur (avec `parent::`)
4. Crée les getters
5. Crée les setters avec validation
6. Implémente les méthodes abstraites
7. Crée la méthode statique
8. Implémente `__toString()`

Lance `php index.php` après chaque ajout → Les erreurs disparaissent progressivement !

---

## Étape 7 : Quand Tout Fonctionne

Quand `php index.php` s'exécute SANS ERREUR et affiche :
- Le nombre d'articles (0 puis 2)
- Les détails des articles formatés
- Les changements de statut (Brouillon → Publié)

**C'EST BON !** 🎉

Commit et push :
```bash
git add .
git commit -m "Workshop OOP completed"
git push -u origin main
```

> Si `git push` échoue, essaie avec `master` : `git push -u origin master`

---

## 🆘 Erreurs Fréquentes

| Tu vois cette erreur | Ça veut dire | Fais ça |
|---------------------|--------------|---------|
| `Class 'Content' not found` | Content.php existe pas ou mal écrit | Crée/vérifie Content.php |
| `Cannot instantiate abstract class` | Article hérite pas de Content | Ajoute `extends Content` |
| `Class Article contains X abstract methods` | Méthodes abstraites pas implémentées | Implémente `publish()` et `getType()` |
| `Call to undefined method` | Méthode manquante | Crée la méthode demandée |
| `Cannot access private property` | Pas de getter | Crée un getter public |
| Rien ne s'affiche avec echo | `__toString()` manquant | Implémente `__toString()` |

---

## 💡 Astuce Pro

**Lance `php index.php` souvent !** Après chaque méthode que tu ajoutes.

Les erreurs PHP sont tes amies - elles te disent exactement ce qu'il manque. 🔍

---

## ✅ Checklist de Fin

- [ ] Content.php : classe abstraite complète
- [ ] Article.php : classe concrète complète
- [ ] `php index.php` fonctionne sans erreur
- [ ] Tu comprends tous les concepts OOP utilisés
- [ ] Code committé et pushé sur ton GitHub

Bravo ! 🚀