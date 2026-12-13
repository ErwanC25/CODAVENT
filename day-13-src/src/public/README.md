
# Chapitre 12 — 404 : Mind Flayer not found

Énoncé : [Calendrier de l’Avent CODA — jour 12](https://codadvent.fr/?day=12)

## Objectif

Créer une page HTML personnalisée pour une erreur `404`.

La page doit contenir :

- un message `404`;
- une présentation ludique ;
- un Web Component encapsulé ;
- un Shadow DOM ;
- aucune information exploitable sur le rover ou l’Upside Down.

## Ma solution

La page [index.html](./index.html) contient :

- un grand code `404`;
- un fond sombre avec une lumière centrale ;
- un message d’erreur ;
- un composant `<mind-flayer-toy>`;
- une petite créature animée dessinée entièrement en CSS ;
- des animations avec prise en compte de `prefers-reduced-motion`.

Le composant utilise `HTMLElement`, `attachShadow()` et `customElements.define()`.

## Structure du composant

Le composant personnalisé est défini avec :

```javascript
class MindFlayerToy extends HTMLElement {
    constructor() {
        super();
        const shadow = this.attachShadow({ mode: "open" });
    }
}

customElements.define("mind-flayer-toy", MindFlayerToy);
```
