# Tiny AI Simulation (`tiny_aisim`)

**Website:** [AISim on CodeLab Edu](https://codelabedu.com/machine-learning-simulations-moodle) · [playground](https://codelabedu.com/play-aisim) · [free question packs](https://codelabedu.com/packs)

[![Moodle Plugin CI](https://github.com/blagojevicboban/moodle-tiny_aisim/actions/workflows/ci.yml/badge.svg)](https://github.com/blagojevicboban/moodle-tiny_aisim/actions/workflows/ci.yml)
[![Moodle](https://img.shields.io/badge/Moodle-4.5%20to%205.3-orange.svg)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-purple.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-GPL%20v3-blue.svg)](LICENSE)

**Tiny AI Simulation** (`tiny_aisim`) is a TinyMCE editor plugin for Moodle that lets teachers **insert and edit interactive AI / machine learning simulations visually**, without writing HTML, in Pages, Books, Lessons, quiz questions and forum posts. The simulations are rendered by **[filter_aisim](https://github.com/blagojevicboban/moodle-filter_aisim)**.

Developed as part of the Erasmus+ **AI for VET** project (*AI for Vocational Education and Training* — [aiforvet.eu](https://aiforvet.eu/)).

> Status: **stable** (v1.0.0).

![AISim — Interactive AI & Machine Learning Simulations in Moodle](docs/screenshots/hero.gif)

---

## 📸 Screenshots

| Gradient Descent Optimization | Confusion Matrix & Live ROC Curve |
|---|---|
| ![Gradient Descent](docs/screenshots/01-gradient-descent.png) | ![Confusion Matrix & ROC](docs/screenshots/02-confusion-matrix-roc.png) |

| Neural Network (XOR Boundary) | Q-Learning Grid Agent |
|---|---|
| ![Neural Network XOR](docs/screenshots/05-neural-network-xor.png) | ![Q-Learning Maze](docs/screenshots/06-qlearning-maze.png) |

---

## ✨ Features

| Feature | Description |
|---|---|
| 🧩 **Editor Integration** | An **Insert AI Simulation** button on the toolbar and **AI Simulation...** in the *Insert* menu. |
| 🎯 **13 Simulation Engines** | Confusion Matrix & Threshold, Gradient Descent Optimization, Polynomial Regression & Regularization, Decision Boundaries (k-NN / Decision Tree), K-Means Clustering, Perceptron & Neural Network, Convolution & Image Filters, Reinforcement Learning (Q-learning), Data Split & Bias, Logistic Regression, Cross-Validation, Data Preparation (EDA), and Recurrent Neural Network (RNN). |
| 🎛️ **Configuration Dialog** | Simulation type, scenario / dataset and its own parameters (threshold, learning rate, initial weight, degree, λ, k, tree depth, hidden layers, neurons, activation), with a live preview. |
| 🔒 **Read-only Mode** | Optionally locks the parameters so students can explore but not change them. |
| ✏️ **Double-click Editing** | Double-clicking a simulation card in the editor reopens the dialog with its current settings. |
| 🛡️ **Safe Placeholders** | Simulations appear in the editor as non-editable cards (`contenteditable="false"`), so their settings are not broken while typing. |
| 🌍 **Multilingual** | The package ships English; Serbian Latin (`sr_lt`) and Serbian Cyrillic (`sr_cr`) translations are in this repository and go to Moodle sites through AMOS. |
| 🔐 **GDPR Compliant** | Implements Moodle's Null Privacy Provider — no personal data is stored. |

---

## 💻 Usage in Moodle

1. In any TinyMCE editor, click **Insert AI Simulation** (or *Insert → AI Simulation...*).
2. Choose the simulation type and scenario, set the parameters and check the preview.
3. Click **Insert Simulation**. The editor shows a card; students see the interactive simulation.

The simulation is saved as a `<div data-aisim="...">` element with its settings in `data-*` attributes, which `filter_aisim` turns into the interactive simulation.

The button is controlled by the `tiny/aisim:viewplugin` capability (managers and teachers by default).

---

## 📋 Requirements

- **Moodle**: 4.5 LTS through 5.3+
- **PHP**: 8.2+
- **[filter_aisim](https://github.com/blagojevicboban/moodle-filter_aisim)**: Must be installed and enabled (renders the simulations).

---

## 🚀 Installation

### Via Git
```bash
cd /path/to/moodle/public/lib/editor/tiny/plugins   # (or lib/editor/tiny/plugins in Moodle < 5.1)
git clone https://github.com/blagojevicboban/moodle-tiny_aisim.git aisim
php admin/cli/upgrade.php
```

Then enable the filter under **Site administration → Plugins → Filters → Manage filters**.

---

## 📚 Documentation & Resources

- 🇷🇸 **[Pedagoško-tehnički priručnik za nastavnike](docs/PRIRUCNIK_ZA_NASTAVNIKE.md)**
- 🇬🇧 **[Pedagogical and Technical Teacher Guide](docs/TEACHER_GUIDE.md)**
- 🇸🇰 **[Pedagogicko-technická príručka pre učiteľov](docs/PRIRUCKA_PRE_UCITELOV.md)**
- 🇵🇹 **[Guia pedagógico e técnico para professores](docs/GUIA_DO_PROFESSOR.md)**
- 🌐 Web version in all four languages: [sim.aiforvet.eu/guide.html](https://sim.aiforvet.eu/guide.html)

---

## 📄 License

Licensed under the [GNU General Public License v3 or later](LICENSE).
Copyright © 2026 Boban Blagojević.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.
