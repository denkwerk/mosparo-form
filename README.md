# TYPO3 Extension `mosparo_form`

This extension integrates the [mosparo](https://mosparo.io) spam protection system into TYPO3.

It enables spam protection for TYPO3 forms using the mosparo validation API and provides flexible mechanisms to support custom form setups.

It includes these features:

* Support for TYPO3 Form Framework
* Support for Extbase-based forms (`<f:form>`)
* Easy integration with custom form systems via a **Form Normalizer**

|                    | URL                                                       |
|--------------------|-----------------------------------------------------------|
| **Repository:**    | https://github.com/denkwerk/mosparo-form                  |
| **Documentation:** | https://docs.typo3.org/p/denkwerk/mosparo-form/2.0/en-us/ |
| **TER:**           | https://extensions.typo3.org/extension/mosparo_form       |

## Compatibility

| Version | TYPO3       | PHP       | mosparo  | Supported Adapters                  |
|---------|-------------|-----------|----------|-------------------------------------|
| 2.0.x   | 13.4 – 14.3 | 8.2 – 8.5 | ≥ 1.4.12 | Form, Extbase, Custom Integration   |
| 1.1.x   | 13.4 – 14.3 | 8.2 – 8.5 | ≥ 1.4.12 | Form, Extbase, Custom Integration   |
| 1.0.x   | 12.4 – 13.4 | 8.1 – 8.4 | ≥ 1.4.12 | Form, Extbase, Custom Integration   |


## Custom Integration via Form Normalizer

You can support any form system (custom form systems like Powermail) by implementing your own `FormNormalizerInterface`.

Documentation:
→ [How to register a custom Form Normalizer](https://docs.typo3.org/p/denkwerk/mosparo-form/2.0/en-us/Configuration/Custom-form-normalizer.html)

## FAQ

Common questions (e.g., multi-step forms, configuration tips) can be found in the [FAQ section](https://docs.typo3.org/p/denkwerk/mosparo-form/2.0/en-us/Faq.html) of the documentation.

## Contributing

We welcome contributions! Feel free to open pull requests or issues on GitHub.
See the [Contribution Guide](https://github.com/denkwerk/mosparo-form/blob/main/CONTRIBUTING.md).

