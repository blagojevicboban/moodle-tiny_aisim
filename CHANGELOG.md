# Changelog

All notable changes to the `tiny_aisim` plugin will be documented in this file.

## 1.0.4 - 2026-12-28 (stable)
- Fixed: the toolbar button, the menu item and the double click on a simulation did not open the dialog in 1.0.3.

## 1.0.3 - 2026-12-27 (stable)
- Moved dialog UI to `ui-lazy.js` (loaded on demand when opening the dialog, removing 10.6 KB from Moodle `first.js`).
- Added PHPUnit tests (`tests/plugininfo_test.php`) and enabled `phpunit` in CI.
- Aligned dependency on `filter_aisim` `1.1.0` (`2026122701`) and updated Marketplace `description.html` with all four AI simulation plugins and recent changes.

## 1.0.2 - 2026-12-05 (stable)
- Toolbar icon is drawn as an outline: Moodle CSS filled the shapes.

## 1.0.1 - 2026-12-05 (stable)
- The toolbar icon is the network, the same as the plugin icon.

## [1.0.0] - 2026-11-14

### Changed
- First stable release: maturity STABLE. All thirteen simulations in the dialog. Requires filter_aisim 1.0.0.

## [0.14.0] - 2026-11-14
### Added
- Recurrent Neural Network (RNN) in the dialog: dataset, sequence length and the weights w, u and v.
  Requires filter_aisim 0.14.0.
- Teacher guide 1.5 (`docs/`).

## [0.13.0] - 2026-11-14
### Added
- Data Preparation (EDA) in the dialog: dataset, k and the pipeline (missing values, outliers, scaling).
  Requires filter_aisim 0.13.0.
- Teacher guide 1.4 (`docs/`).

## [0.12.0] - 2026-11-14
### Added
- Cross-Validation in the dialog: dataset, polynomial degree and number of folds. Requires filter_aisim 0.12.0.
- Teacher guide 1.3 (`docs/`).
### Changed
- The dialog is a Mustache template (`templates/dialog.mustache`, `dialog_footer.mustache`); the fields of every
  simulation are described as data in `ui.js`, and the editor card and preview are built as DOM nodes.
- The option labels (scenarios, datasets, filters, maps) are the language strings of filter_aisim, so the dialog
  shows them in the user's language instead of fixed English and Serbian texts.
- Fields shared by several simulations (dataset, k, learning rate, threshold) keep their own default per simulation.
- Regression accepts degrees 1 to 9 and any regularisation from 0 to 0.5, as the simulation does.
- CI also runs the Mustache linter.

## [0.11.0] - 2026-11-14
### Added
- Logistic Regression in the dialog: dataset, weights w1 and w2, bias b, decision threshold and learning rate.
- Teacher guide 1.2 (`docs/`).

### Changed
- Requires filter_aisim 0.11.0, which also makes the read-only option work in the inserted simulations.

## [0.10.1] - 2026-11-14
### Fixed
- Added the missing capability string `aisim:viewplugin` (reviewer issue #2).
- Added the full Moodle GPL boilerplate header to all AMD source files (reviewer issue #3).

## [0.10.0] - 2026-11-08
### Changed
- Placed the AI Simulation button directly in the main `content` toolbar for immediate accessibility.
- Allowed plugin in all editor contexts (`is_enabled()` returns true, capability in `CONTEXT_SYSTEM`).
- Version alignment with `filter_aisim` 0.10.0 and `qtype_aisim` 0.10.0.

## [0.9.1] - 2026-10-30
### Changed
- Teacher guide 1.1 (`docs/`), also in Slovak and Portuguese.
- The release package contains English strings only (other languages go through AMOS).
- Maturity: beta.

## [0.9.0] - 2026-10-30
### Added
- Data Split & Bias in the dialog (population, sample size, share of factory B, test share, k).

## [0.8.0] - 2026-10-30
### Added
- Reinforcement Learning (Q-learning) in the dialog (map, learning rate α, discount factor γ, exploration ε).

## [0.7.0] - 2026-10-30
### Added
- Convolution & Image Filters in the dialog (image, ready-made filter, optional target filter).

## [0.6.0] - 2026-10-30
### Added
- Perceptron & Neural Network in the dialog (dataset, hidden layers, neurons per layer, activation, learning rate).

### Fixed
- The dialog offered datasets the simulations do not have (regression "linear" and "noisy", K-Means "rings"); it now
  offers sine / quadratic / engine and blobs3 / blobs4 / uniform. Added the gradient descent "plateau" profile.

## [0.5.1] - 2026-10-30
### Changed
- Students no longer get the AI Simulation button by default (`tiny/aisim:viewplugin` is given to managers and teachers only). The upgrade removes the old default from student roles.
- README aligned with `qtype_aisim` and `filter_aisim`.

## [0.5.0] - 2026-10-28
### Added
- Initial release of Tiny AI Simulation (`tiny_aisim`) editor plugin.
- Visual modal dialog for inserting and configuring all 5 AI simulations (`confusion_matrix`, `gradient_descent`, `regression`, `knn_tree`, `kmeans`).
- Support for inline simulation placeholder cards with `contenteditable="false"`.
- Double-click inline editing to modify parameters of existing simulation blocks.
- Full localization in English (`en`), Serbian Latin (`sr_lt`), and Serbian Cyrillic (`sr_cr`).
- GDPR Null Privacy Provider implementation.
- Automated CI testing workflow covering Moodle 4.5 through 5.3 with MariaDB and PostgreSQL.

