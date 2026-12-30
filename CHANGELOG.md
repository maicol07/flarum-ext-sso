# Changelog

<a name="2.0.2"></a>
## [2.0.2](https://github.com/maicol07/flarum-ext-sso/compare/2.0.1...2.0.2)

> Released on December 30, 2026

### 🐛 Bug Fixes

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/5936081b1697f028ac3bc3ffc841ad0a4e87ab98"><code>5936081</code></a> <b>jwt:</b> 🐛 log in by id only when the account matches the token</summary>

  > An issuer sending its own ids could log its users into unrelated Flarum
  > accounts: the id is now trusted only if the email or the username match, or
  > when the token carries neither. A missing id no longer crashes the endpoint.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/1161c7848ad9e634cbd3c4b1ce6cca1bac6a7977"><code>1161c78</code></a> <b>jwt:</b> 🐛 set a random password on the created users</summary>

  > The password column is not nullable: the creation failed on SQLite and
  > PostgreSQL, and only worked on MySQL because Flarum disables its strict mode.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/64cab2fa847d94837733f9f56795588dd8ee887b"><code>64cab2f</code></a> <b>jwt:</b> 🐛 keep the avatar when the token has none</summary>

  > The login cleared the avatar of the users whose token had no avatarUrl.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/9f819016c7df08d8925d0a07cd4836b2956bf2be"><code>9f81901</code></a> <b>jwt:</b> 🐛 dispatch the events of the created users</summary>

  > The Registered event was raised on the model but never released, so the other
  > extensions did not see the signups.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/ae83dc8ddee22399cc2f17ecaf9a157ee9e6bbb8"><code>ae83dc8</code></a> <b>jwt:</b> 🐛 answer 400 to the requests without a usable token</summary>

  > The status set with http_response_code() was overwritten by the error response,
  > so the missing, malformed or incomplete tokens were reported as 500.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/619c89397d11726170283f52e7f13582333935c5"><code>619c893</code></a> <b>jwt:</b> 🐛 handle the missing remember claim and JWT settings</summary>

  > Both crashed the endpoint with a TypeError: remember now defaults to false and
  > an endpoint without issuer or signer key denies every token.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/4293ee94b4cb09929be5e64bff699c64c9a3fba9"><code>4293ee9</code></a> <b>jwt:</b> 🔒 reject the tokens without expiration</summary>

  > LooseValidAt ignores a missing exp claim, so such a token could be replayed
  > forever. The issuers must now always set it.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/18e9e6c6e5004890044de36e57665e1d54e5ec8a"><code>18e9e6c</code></a> 🔒 activate only the users created through the SSO</summary>

  > Every registered user was activated, even with Flarum's own signup, skipping
  > the email confirmation. The SSO creates its users with an admin API key.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/041d3a00dfc53d1871472adb3454ac63bd39bed5"><code>041d3a0</code></a> 🐛 migrate the value of the legacy signup button setting</summary>

  > The name of the setting was stored instead of its value, so the signup button
  > was always removed.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/e926976d158404e2b0aaafe73f4cf3ec5ee2182f"><code>e926976</code></a> 🐛 accept avatarUrl in the users API again</summary>

  > Flarum 2 rejects it as read-only before the listener runs, and Intervention
  > Image 3 cannot read the URLs anyway. Admins (the SSO API keys) can now set it:
  > like in the JWT login, the avatar is linked and not downloaded.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/b1eeee1420b61f75c7585cda065af5e5511d97f8"><code>b1eeee1</code></a> 🐛 keep the query string when logging in from the cookie</summary>

  > The redirect after the login dropped it.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/e9c086c903cf63e25ae40b4cf4783bac12c73b1e"><code>e9c086c</code></a> 🐛 log out on the SSO logout cookie and redirect without dying</summary>

  > In Flarum 2 GET /logout only shows a confirmation page, where the logout cookie
  > kept sending the users: the middleware now logs them out itself.
  > The redirect to the logout URL moves there from the event listener, whose die()
  > skipped the other listeners and the removal of the remember cookie, and sent an
  > empty Location without a logout URL.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/e3a671a57d58054a44e3bfea54c8f04574872b88"><code>e3a671a</code></a> <b>provider:</b> 🐛 send valid user data to the client forums</summary>

  > The updates iterated over the whole JSON:API payload, sending nested attributes
  > that Flarum 2 refuses, and looked the renamed users up by their new username.
  > The signups sent a bio and empty attributes, refused as well.

  </details>
- [`718acc1`](https://github.com/maicol07/flarum-ext-sso/commit/718acc106692b7c1f04b0108738ba8af64cb48bd) **forum:** 🐛 replace the signup button without a login one
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/921043ba62063b8fa7329c97bdc459b154cc01ee"><code>921043b</code></a> <b>jwt:</b> 🐛 refuse the new users with a taken username</summary>

  > A token with an unknown email and the username of another account crashed on the
  > unique index. It is now a validation error: logging into that account would let
  > the issuer take over accounts it does not own.

  </details>

### ♻️ Code Refactoring

- [`0243919`](https://github.com/maicol07/flarum-ext-sso/commit/0243919a3403f95e97e34861d8967c987d084e06) 🔥 remove unused imports, variable and assertion
- [`208271e`](https://github.com/maicol07/flarum-ext-sso/commit/208271e33f35fa1784ac81bee9c96fb932ff53a0) **jwt:** ♻️ simplify the login controller
- [`f0ee254`](https://github.com/maicol07/flarum-ext-sso/commit/f0ee2549c67cf9f79ef7b3c81b40de04e318c0ef) ♻️ inject the dependencies resolved from the container

### 📝 Docs changes

- [`e81ae34`](https://github.com/maicol07/flarum-ext-sso/commit/e81ae3457e5704480b1728d9a1976bf473cbd222) 📝 describe the current release flow
- [`67ee1f0`](https://github.com/maicol07/flarum-ext-sso/commit/67ee1f03e8fc4507417bb3286daaf3868e315a81) **readme:** 📝 remove outdated services health badge

### ✅ Tests

- [`569553b`](https://github.com/maicol07/flarum-ext-sso/commit/569553bd1ae065b382f9fef9477c4e91761545aa) ✅ cover the SSO flows with Pest

### 👷 CI changes

- [`1b470a5`](https://github.com/maicol07/flarum-ext-sso/commit/1b470a54d9e03791a0f4e841a8d1524b7281f5f6) 👷 move the CI to the maicol07/actions reusable workflows
- [`14bbe13`](https://github.com/maicol07/flarum-ext-sso/commit/14bbe13866dd71dcd351a8c13a7bbb39aee47a17) 👷 add Dependabot updates
- [`b5baecf`](https://github.com/maicol07/flarum-ext-sso/commit/b5baecf6c037536a46fa8d59d5542b402c9f4bed) 👷 add the quality jobs
- [`9f7df9d`](https://github.com/maicol07/flarum-ext-sso/commit/9f7df9d4e30332dfe9a6b56f86f76064416dc2ff) 👷 run the Pest tests and require the quality jobs to release
- [`c6003a2`](https://github.com/maicol07/flarum-ext-sso/commit/c6003a26fee80314638acffac7baba415b1f599a) 👷 move to maicol07/actions v2 and skip the checks on the release merge
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/3bdb787c8d42e21415c62e33fbe71821f2863ba7"><code>3bdb787</code></a> 🐛 hold the release when a check was cancelled</summary>

  > !failure() is false only for failed needs: a cancelled check let the release run.

  </details>
- [`2839cdd`](https://github.com/maicol07/flarum-ext-sso/commit/2839cdd8567cffa9561d3c17bbe010f67d8485b4) 👷 pass the Gemini key to the release job
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/555e729e72013afe61d1d33472812f7dd5703156"><code>555e729</code></a> 🔒 run the checks on a fork PR from a release&#x2F;next branch</summary>

  > Anyone could name a branch release/next to skip them, and a skipped
  > required check counts as passed. Same condition as maicol07/actions v2.2.0.

  </details>

### Other changes

- [`fec14e8`](https://github.com/maicol07/flarum-ext-sso/commit/fec14e8d10514ff0738cdd7715ce1603446415fa) 🔧 skip the release commits in the changelog
- [`fb3c776`](https://github.com/maicol07/flarum-ext-sso/commit/fb3c776d69b70b9e1a05e4e49279dc9b20901074) 🔥 drop Renovate in favour of Dependabot
- [`ccc363e`](https://github.com/maicol07/flarum-ext-sso/commit/ccc363e98f148d3afa3acdb1d4f7132cc888bf7e) 🔧 drop the redundant PSR-4 prefixes
- [`1fd0197`](https://github.com/maicol07/flarum-ext-sso/commit/1fd0197a5f01c93c18a0f1757ea7428a6638f556) 🔧 make the frontend format and type checks pass
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/d367aa7be74fd18f3bacd904e9c442ed6e5cc5e3"><code>d367aa7</code></a> 🔧 add shared OpenIDEA project config</summary>

  > Share the local MariaDB `flarum` data source (no saved password) and
  > ignore the per-user IDE state (shelf and changelists).

  </details>

<a name="2.0.1"></a>
## [2.0.1](https://github.com/maicol07/flarum-ext-sso/compare/2.0...2.0.1)

> Released on October 10, 2026

### 🐛 Bug Fixes

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/c181b4dc9d3183f4a694f0cf0914b7761abd0d9f"><code>c181b4d</code></a> <b>jwt:</b> 🐛 actually apply JWT validation constraints</summary>

  > withValidationConstraints() is immutable since lcobucci/jwt 5.5, so the
  > issuer, audience and validity checks were never asserted.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/57617b2fde3c1313ba2bfc4a4ee5bc30c9dc850a"><code>57617b2</code></a> <b>jwt:</b> 🐛 inject ExtensionManager in JWTSSOController</summary>

  > $this->extensions was never defined, crashing the endpoint when creating
  > a new user.

  </details>

### ♻️ Code Refactoring

- [`9cc49a1`](https://github.com/maicol07/flarum-ext-sso/commit/9cc49a1172c4a5f79d682d840a0bc13e198db207) ♻️ apply Rector PHP 8.3 rules

### 📝 Docs changes

- [`2218775`](https://github.com/maicol07/flarum-ext-sso/commit/221877586c9e5b7b11bc93edaf56bfeb96e52f0f) 📝 add AGENTS.md with tooling and release flow

### 👷 Building scripts changes

- [`96b9a21`](https://github.com/maicol07/flarum-ext-sso/commit/96b9a215185b2890f01fd7f841cc78670de100e4) ⬆️ require PHP 8.3 and target it in Rector

### 👷 CI changes

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/05eac46478e3cffc044faeeab84ca97b2c0aafca"><code>05eac46</code></a> 👷 replace git-chglog with git-cliff</summary>

  > Release notes and CHANGELOG.md are now generated by git-cliff when a
  > GitHub release is published.

  </details>

### Other changes

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/1f659cfde6cf8430bdb8bba6e8f60ae3342df284"><code>1f659cf</code></a> ✨ update project configuration files for PHP 8.3 compatibility</summary>

  > - Updated php_language_level in php.xml to 8.3
  > - Enabled commit message spell checking in vcs.xml
  > - Added new configuration files for conventional commits and data sources

  </details>
- [`c041484`](https://github.com/maicol07/flarum-ext-sso/commit/c0414842b63443e1b304ea058fda10096096b4ed) Chore: ✨ update dependencies in php.xml and composer.json for improved compatibility

<a name="2.0"></a>
## [2.0](https://github.com/maicol07/flarum-ext-sso/compare/1.11.7...2.0)

> Released on May 23, 2026

### ♻️ Code Refactoring

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/0f90975f1cda509a2b60f766dfa0575976b849b5"><code>0f90975</code></a> <b>settings:</b> ✨ update classes to use readonly properties and improve type declarations</summary>

  > - Changed classes to use readonly properties for better immutability
  > - Improved type declarations for clarity and type safety
  > - Cleaned up unnecessary comments and code for better readability

  </details>
- [`d3f0647`](https://github.com/maicol07/flarum-ext-sso/commit/d3f06473e2f24ccd93e3e88389e7d2a2e9a44ff3) Refactor(UserUpdated): ✨ update UserUpdated class to use readonly properties and dependency injection for ImageManager
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/d3e5a816b485f80ff3d135b3669e7182a4347945"><code>d3e5a81</code></a> <b>JWTSSO:</b> ✨ update JWTSSOController to handle user registration with new event and improved user creation logic</summary>

  > - Replaced direct user registration with event-driven approach using Registered event
  > - Enhanced user creation by setting additional attributes and using Carbon for timestamps
  > - Updated dependencies in composer.json for better compatibility

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/9ae7d01ce6a0ebe60c5e4354721975c72fa14a8d"><code>9ae7d01</code></a> <b>ProviderModeListener:</b> ✨ update event subscriptions to include LoggedOut handling</summary>

  > - Added handling for LoggedOut event to improve user session management
  > - Refactored event listener registration for better organization and clarity

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/6c822576489077c2180e971cd6d2a8f4e207c072"><code>6c82257</code></a> ✨ update method names to use __invoke for improved clarity and consistency</summary>

  > - Changed method names in ActivateUser, AddLogoutRedirect, and UserUpdated classes to __invoke for better adherence to PHP conventions.
  > - This enhances the readability and usability of the classes as callable objects.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/79104d4aef7ebde1340d2dc623f071074db2573d"><code>79104d4</code></a> <b>LoginMiddleware:</b> ✨ update token retrieval logic for improved clarity</summary>

  > - Simplified access token and remember token retrieval from cookies
  > - Enhanced readability by reducing inline conditional checks

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/82edae01ec5f251e954e49d57c22d31442153871"><code>82edae0</code></a> <b>index:</b> ✨ update Link component for manage account button</summary>

  > - Replaced anchor tag with Link component for better integration with Flarum's routing
  > - Updated type definition in getItems function for improved flexibility

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/9912def2cdfcc5e19ea61a7ee3ea05640062666e"><code>9912def</code></a> <b>SettingsPage:</b> ✨ update SettingsPage export and extend functionality</summary>

  > - Changed SettingsPage to default export for better import consistency
  > - Introduced extend.ts to manage admin page registration

  </details>

### Other changes

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/6a65050e467069aaf466a6139fa060e70ff3d5ad"><code>6a65050</code></a> <b>phpstorm:</b> ✨ add PhpCodeSniffer, PhpStan, and Psalm configurations</summary>

  > - Added PhpCodeSniffer settings for code style enforcement
  > - Integrated PhpStan for static analysis
  > - Included Psalm for type checking

  </details>
- [`fe07b23`](https://github.com/maicol07/flarum-ext-sso/commit/fe07b23be5b20892f319c89ffd8c6da8d4c3b00b) **gitignore:** ✨ add copilot data files to .gitignore
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/ea8264c1705ad1e4d362e7adfb0a78b5704b8df7"><code>ea8264c</code></a> <b>2.0:</b> Update dependencies</summary>

  > Update dependencies to Flarum 2.0 compatible versions.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/e17b9ffb065b688079906f39387ef2d764331fe4"><code>e17b9ff</code></a> <b>2.0:</b> Update infrastructure</summary>

  > Update the extension infrastructure

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/67e28019b8fbdd6744dfad0e5862ab62ac1fd9d4"><code>67e2801</code></a> <b>2.0:</b> Adapt to extending lazy modules</summary>

  > Some Flarum modules are now lazy loaded. Extending them requires a different approach.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/b8a5dcad8dafce6420eca7c87a77a443513c3dc1"><code>b8a5dca</code></a> <b>2.0:</b> Misc frontend changes</summary>

  > Miscellaneous frontend changes

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/71b76be16adb85f84863ac2497f8dfcc2d75e669"><code>71b76be</code></a> <b>2.0:</b> Misc backend changes</summary>

  > Miscellaneous backend changes

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/d531e2363914034760a76b0dab6159fe14a89b5d"><code>d531e23</code></a> <b>settings:</b> ✨ refactor settings serialization to use a dynamic approach</summary>

  > - Consolidated settings serialization into a loop for better maintainability
  > - Simplified code structure by removing repetitive serialization calls

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/5c7e09a764bb9bde08e0dee86cc86982c2260b9c"><code>5c7e09a</code></a> <b>dependencies:</b> ✨ update devDependencies to include @types&#x2F;mithril-global and remove unused packages</summary>

  > - Added @types/mithril-global for improved type definitions.
  > - Removed outdated and unused packages to clean up the project dependencies.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/9464179c9ae0028b3f7547ba711ebad46ba70939"><code>9464179</code></a> ✨ update php.xml include paths for additional dependencies</summary>

  > - Removed unused path for json-api
  > - Added paths for phpstan, rector, and lcobucci/clock to enhance project functionality

  </details>

<a name="1.11.7"></a>
## [1.11.7](https://github.com/maicol07/flarum-ext-sso/compare/1.11.6...1.11.7)

> Released on September 14, 2025

### Other changes

- [`0f4b466`](https://github.com/maicol07/flarum-ext-sso/commit/0f4b466931d446114d86f0031114c75644304528) **deps:** ⬆️ Update mithril and webpack to latest versions
- [`8dd8861`](https://github.com/maicol07/flarum-ext-sso/commit/8dd8861f850169c1750cf814a5796f812cbc9646) **phpstorm:** Update IDE configuration for Laravel and add new include paths
- [`27fb29c`](https://github.com/maicol07/flarum-ext-sso/commit/27fb29ce455a556ab2fa68d58047fdc9606f2b48) **deps:** ⬆️ Update mithril to version 2.3.7
- [`fbdbe01`](https://github.com/maicol07/flarum-ext-sso/commit/fbdbe013e42f2b4fe5304c46038e551ab8688852) **deps:** ⬇️ downgrade flarum-webpack-config to version 2.0.2
- [`9a136c9`](https://github.com/maicol07/flarum-ext-sso/commit/9a136c97e79d2f120a3d75e33b785477460176b5) **deps:** Updated lock

<a name="1.11.6"></a>
## [1.11.6](https://github.com/maicol07/flarum-ext-sso/compare/1.11.5...1.11.6)

> Released on July 31, 2025

### 🐛 Bug Fixes

- [`b9e1599`](https://github.com/maicol07/flarum-ext-sso/commit/b9e15999efbe668e2abb58938f8f8b2c9b21279f) Do not redirect to `/null` if no login URL is set

### Other changes

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/a26fee056b2aba25f27082931bc937ac338c0134"><code>a26fee0</code></a> <b>phpstorm:</b> Update PHP include paths</summary>

  > Added paths for newly installed dependencies.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/1efb8b8eb38a980bc8c7d569352023dbe68e766d"><code>1efb8b8</code></a> <b>deps:</b> ⬆️ Update dependencies</summary>

  > Update various development dependencies to their latest versions.  This includes updates to TypeScript, Prettier, and Webpack.  Addresses security vulnerabilities and improves compatibility.

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/71324336d47d8519adbf74d08825ec62feeb3d0d"><code>7132433</code></a> <b>deps:</b> ⬆️ Update PHP and JS dependencies</summary>

  > Updated `composer.json` and `package.json` dependencies, including `lcobucci/jwt`, `typescript`, `prettier`, `webpack`, and others. Adjusted `require-dev` dependencies for better organization.

  </details>
- [`2b5f9d5`](https://github.com/maicol07/flarum-ext-sso/commit/2b5f9d5cf4f12e01d5510b7a45a7d04944b415bc) **phpstorm:** Configure commit message inspection settings
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/8ad8b17e0e530493f8233cba3cce62dd06dafa7b"><code>8ad8b17</code></a> <b>deps:</b> ⬆️ Update JS dependencies</summary>

  > Upgraded development dependencies in `package-lock.json`, including updates to TypeScript, Prettier, Webpack, and other related modules. Introduced new dependencies like `acorn-import-phases` and updated various licenses and metadata for compatibility improvements.

  </details>
- [`5587f29`](https://github.com/maicol07/flarum-ext-sso/commit/5587f29edc7e2dedf61d9edaf0c014c64bbd9c4c) **phpstorm:** Add IDE configuration files for Blade, Laravel, GitToolBox, and inspections

### 🔀 Pull Requests

- [`2d9fbc9`](https://github.com/maicol07/flarum-ext-sso/commit/2d9fbc931a3eeef46226bb6cb802c1b141c88c6a) Merge pull request #24 from SKevo18/master

<a name="1.11.5"></a>
## [1.11.5](https://github.com/maicol07/flarum-ext-sso/compare/1.11.4...1.11.5)

> Released on March 10, 2023

### 🐛 Bug Fixes

- [`2795bce`](https://github.com/maicol07/flarum-ext-sso/commit/2795bced519c1114f1e308f9e73fe0d228943a44) 🐛 Fix wrong event type when deleting an user

### 📝 Docs changes

- [`7fd176c`](https://github.com/maicol07/flarum-ext-sso/commit/7fd176c3ff98dba74ea84de9c299be6452b7d02a) 📝 Removed bazaar references

### Other changes

- [`d389a1c`](https://github.com/maicol07/flarum-ext-sso/commit/d389a1c5df684b1a55bfba9bbad4d97f4afd6b28) Added composer.lock
- [`f957f86`](https://github.com/maicol07/flarum-ext-sso/commit/f957f86063ee9b687b5916e6fea519b5bea5c273) Added IDE settings
- [`91a8e68`](https://github.com/maicol07/flarum-ext-sso/commit/91a8e68bcde793d35565d9c625ca24937098464a) 🙈 Added composer.lock in .gitignore
- [`55baf16`](https://github.com/maicol07/flarum-ext-sso/commit/55baf1640071ebef30ca98b02b3e588be30aadca) **deps:** ⬆️ Upgraded dependencies

### ⏪ Reverts

- [`b109334`](https://github.com/maicol07/flarum-ext-sso/commit/b10933460fe2b438067ad0dd31e342ab615352fe) Revert "chore: Added composer.lock"

<a name="1.11.4"></a>
## [1.11.4](https://github.com/maicol07/flarum-ext-sso/compare/1.11.3...1.11.4)

> Released on December 13, 2022

### 🐛 Bug Fixes

- [`2619af0`](https://github.com/maicol07/flarum-ext-sso/commit/2619af0f13b10a7e9c7aa51722fbf34fa845185c) 💬 Fix untraslated button
- [`769495a`](https://github.com/maicol07/flarum-ext-sso/commit/769495aeeb47f55352550d7df7af6bfd0b0baaf4) 🐛 Fix initializer not loaded on page refresh

### ⚡ Performance Improvements

- [`f074256`](https://github.com/maicol07/flarum-ext-sso/commit/f074256583433e5600634fa6fa3f90188d69d6f3) ⚡ Improved responsiveness of settings page

### Other changes

- [`168fa9d`](https://github.com/maicol07/flarum-ext-sso/commit/168fa9d8803be47ed05b86f69dc696de2c8ad4a7) Added casting to settings function
- [`5b9567c`](https://github.com/maicol07/flarum-ext-sso/commit/5b9567c53fdd60e32ccafcb48e0fc7e77476d806) **deps:** ⬆️ Updated dependencies

<a name="1.11.3"></a>
## [1.11.3](https://github.com/maicol07/flarum-ext-sso/compare/1.11.2...1.11.3)

> Released on November 16, 2022

### 🐛 Bug Fixes

- [`de71fb1`](https://github.com/maicol07/flarum-ext-sso/commit/de71fb1639a551e78af1aba3ab146281ebfd5add) Re-added missing Logout URL setting

<a name="1.11.2"></a>
## [1.11.2](https://github.com/maicol07/flarum-ext-sso/compare/1.11.1...1.11.2)

> Released on October 26, 2022

### ✨ Features

- [`8ea8f8f`](https://github.com/maicol07/flarum-ext-sso/commit/8ea8f8fed95b7ffd4a42cca4d2f5027f28eb3f27) ✨ Fix login redirects in embeded mode

### 🔀 Pull Requests

- [`da54638`](https://github.com/maicol07/flarum-ext-sso/commit/da546382d47199b79903f4fe58a249e32ffe4407) Merge pull request #17 from ruslanbelziuk/embed_support

<a name="1.11.1"></a>
## [1.11.1](https://github.com/maicol07/flarum-ext-sso/compare/1.11...1.11.1)

> Released on October 21, 2022

### 🐛 Bug Fixes

- [`aa58e2b`](https://github.com/maicol07/flarum-ext-sso/commit/aa58e2bf0b1602c510df58b6472f38d9499ecdd1) 🐛 logout middleware redirect

### 🔀 Pull Requests

- [`86e0a09`](https://github.com/maicol07/flarum-ext-sso/commit/86e0a09080c117ccf2d5c03fc564f08989486bec) Merge pull request #16 from ruslanbelziuk/fix_logout_middleware

<a name="1.11"></a>
## [1.11](https://github.com/maicol07/flarum-ext-sso/compare/1.10.3...1.11)

> Released on October 02, 2022

### ✨ Features

- [`a15b3e9`](https://github.com/maicol07/flarum-ext-sso/commit/a15b3e94a8529695514bbb370d72728597adb290) ✨ Added settings page
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/2d7f772a1a6223bc235ffb043bd398bee6a2f0af"><code>2d7f772</code></a> ✨ Added provider mode</summary>

  > Sponsored by @kuaza from https://sorucevap.com

  </details>

### 🐛 Bug Fixes

- [`d10faf5`](https://github.com/maicol07/flarum-ext-sso/commit/d10faf5006a23baefff0d2b52037a59bf2be03b8) Fix method deprecation

### ♻️ Code Refactoring

- [`eac0f58`](https://github.com/maicol07/flarum-ext-sso/commit/eac0f5814bd779a1e1a2b24b654a95bdacb3612e) ♻️ Standardized JS config and gitignore
- [`f7e1368`](https://github.com/maicol07/flarum-ext-sso/commit/f7e1368b65bc01d1bf31c55f7f36b11ff699c916) 🎨 Formatted code

### 👷 CI changes

- [`ff8df07`](https://github.com/maicol07/flarum-ext-sso/commit/ff8df07e5ecda4c2338c14c31e3c85f4fbcf9313) Improved changelog generation
- [`d771657`](https://github.com/maicol07/flarum-ext-sso/commit/d771657407f0e71004b938a9abcc2056dcf50fa2) Added backend action
- [`699ec7f`](https://github.com/maicol07/flarum-ext-sso/commit/699ec7f55dd5461f38d8bf8ed01bfccb49ab958b) Disable TS checks
- [`bdf9671`](https://github.com/maicol07/flarum-ext-sso/commit/bdf9671f0a377f8977511c50d63f1716966c3581) 💚 Fix JS build action
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/4674f1b530c42285e2545514bcbc58f294427db2"><code>4674f1b</code></a> Removed build action</summary>

  > Already included in frontend

  </details>

### Other changes

- [`990e838`](https://github.com/maicol07/flarum-ext-sso/commit/990e83847c137b624c3cad6cb6b7510fd60ed0d6) Updated JS to TS, CI and config to latest update
- [`bec87c5`](https://github.com/maicol07/flarum-ext-sso/commit/bec87c59eab9b3ab98132152ef09094b34868a44) **deps:** Added bundlewatch
- [`9a233fb`](https://github.com/maicol07/flarum-ext-sso/commit/9a233fb99c093a49b1bfc527441e5385a7bc8725) **deps:** ⬆️ Updated dependencies
- [`ea3861b`](https://github.com/maicol07/flarum-ext-sso/commit/ea3861b8be3480b75fc077564dc9b224eb42718a) **deps:** ⬆️ Updated dependencies
- [`dc62612`](https://github.com/maicol07/flarum-ext-sso/commit/dc626126f9ac2b1227361290f6b0419df46dd0c2) **deps:** ⬆️ Upgraded dependencies

<a name="1.10.3"></a>
## [1.10.3](https://github.com/maicol07/flarum-ext-sso/compare/1.10.2...1.10.3)

> Released on October 21, 2021

### 🐛 Bug Fixes

- [`ecc0676`](https://github.com/maicol07/flarum-ext-sso/commit/ecc0676dbd3b2d4f6aed7a6a673865c28dd971ee) Signup button points to logout URL
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/5b7afa3d0dbd9f57a481942f867a4bcdb3c1fc5c"><code>5b7afa3</code></a> Unblock other extensions routes</summary>

  > It was impossible for other extensions, loaded after SSO to register new routes

  </details>

<a name="1.10.2"></a>
## [1.10.2](https://github.com/maicol07/flarum-ext-sso/compare/1.10.1...1.10.2)

> Released on August 09, 2021

### ✨ Features

- [`8b70076`](https://github.com/maicol07/flarum-ext-sso/commit/8b70076deea992c7a69ae45a10d49077edaaef77) **code_tools:** ✨ Added Prettier instead of ESLint
- [`fd9bc60`](https://github.com/maicol07/flarum-ext-sso/commit/fd9bc60f9eef914f637aecdc4fd6be16c0af4f88) ✨ Added Typescript config to get Flarum typing definitions

### 🐛 Bug Fixes

- [`f9cb9f4`](https://github.com/maicol07/flarum-ext-sso/commit/f9cb9f4c957fd0ffb9ee3b2b8ff88b19e3b1cd51) 🐛 Wrong app namespace
- [`ddb3082`](https://github.com/maicol07/flarum-ext-sso/commit/ddb3082801a6ec486490991d4f87c28e58206077) 🐛 Fixed login modal opening when new discussion button is clicked
- [`41d1f44`](https://github.com/maicol07/flarum-ext-sso/commit/41d1f44b2507a1eacbcb1ea655b9d53af63739c1) 🐛 Fixed login modal opening when new discussion button is clicked
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/3e24b492adb415f6b6dd1508523421155dedefdf"><code>3e24b49</code></a> New Discussion button opening the Login modal</summary>

  > Also did some major refactor

  </details>

### ⚡ Performance Improvements

- [`6fbd7f9`](https://github.com/maicol07/flarum-ext-sso/commit/6fbd7f990dd55f2a74dcd34e82f92521f55a1c65) ⚡ Better frontend settings helper

### ♻️ Code Refactoring

- [`f17a9a5`](https://github.com/maicol07/flarum-ext-sso/commit/f17a9a5057cb1241f9c56a9118a277ba5526bfa5) ♻️ Removed ESLint comments
- [`edbd507`](https://github.com/maicol07/flarum-ext-sso/commit/edbd507f36832ec95f88eeb83898408e42f804d2) ♻️ Removed old Webpack config
- [`3dce5dc`](https://github.com/maicol07/flarum-ext-sso/commit/3dce5dc3b0d87dff62e7013b6adbe36519551823) Reformatted build action

### 👷 CI changes

- [`086bdea`](https://github.com/maicol07/flarum-ext-sso/commit/086bdeae4e9b61b79857eea269ff2640fd10c088) 👷 Updated changelog generation
- [`646203c`](https://github.com/maicol07/flarum-ext-sso/commit/646203ce9c6c98d9b9f6c747d82c420e36903c92) 👷 Added conditional commit messages to changelog action
- [`b8e32e2`](https://github.com/maicol07/flarum-ext-sso/commit/b8e32e23cd3f562af0de63082134504989dadfb6) 👷 Added Flarum Bot to automatically compile JS
- [`f244d0f`](https://github.com/maicol07/flarum-ext-sso/commit/f244d0f4d99085740c1ae633a0d1db3aeec3b069) Updated build action
- [`3233f94`](https://github.com/maicol07/flarum-ext-sso/commit/3233f943c4988562c5ce48c82eb58e2fdee3f7a5) Trigger changelog workflow when JS build has finished

### Other changes

- [`3e99300`](https://github.com/maicol07/flarum-ext-sso/commit/3e993006fb9e97d839010ffa39d7939f8424a5e9) **meta:** Updated extension icon colors for better contrast
- [`4145636`](https://github.com/maicol07/flarum-ext-sso/commit/41456364e5f6dc6b086eba83bb33beee4268a5fc) **deps:** ⬆️ Upgraded Flarum Webpack config
- [`5035a00`](https://github.com/maicol07/flarum-ext-sso/commit/5035a005ebc2913dc478499c86ce4174a49d1463) Updated compiled JS

<a name="1.10.1"></a>
## [1.10.1](https://github.com/maicol07/flarum-ext-sso/compare/1.10...1.10.1)

> Released on June 12, 2021

### 🐛 Bug Fixes

- [`8b1673f`](https://github.com/maicol07/flarum-ext-sso/commit/8b1673fdfd0951c7e5206b8adab9696bc4bbc679) 🐛 login middleware redirect (#12)
- [`1f0c404`](https://github.com/maicol07/flarum-ext-sso/commit/1f0c404e6098ade4d8e18004f1621feed0bc6135) 🐛 JWT signup not working

### ⚡ Performance Improvements

- [`b74c90c`](https://github.com/maicol07/flarum-ext-sso/commit/b74c90cb94c6cf3323614228dcf600f3b1fdf7c4) ⚡ Use dot notation to set array value

### 📝 Docs changes

- [`5e84bf4`](https://github.com/maicol07/flarum-ext-sso/commit/5e84bf42ceb3977329d5ded195f316294173d06c) 📝 Fixed PHPDocs

### 👷 Building scripts changes

- [`cdd86ea`](https://github.com/maicol07/flarum-ext-sso/commit/cdd86eacebe534fa5167628de1507b42fe3663bb) Fix Changelog action
- [`1513c86`](https://github.com/maicol07/flarum-ext-sso/commit/1513c86854f2f3fbada6b221dfba972799ba7d69) Fix Changelog action (2nd attempt)
- [`62a219b`](https://github.com/maicol07/flarum-ext-sso/commit/62a219bc27e92e13dfc0e7f060a748a3cd24bae6) Fix Changelog action (3rd attempt)
- [`33f2e49`](https://github.com/maicol07/flarum-ext-sso/commit/33f2e49576ade3a97f56229b9056e0f65f0e912f) Fix Changelog action (4th attempt)
- [`df60303`](https://github.com/maicol07/flarum-ext-sso/commit/df60303d434d021eb37b6db3cf10401a0eeff7b5) Fix Changelog action (4th attempt)
- [`7c3b9bf`](https://github.com/maicol07/flarum-ext-sso/commit/7c3b9bf7702fc4a128122de8fc3d2d57250b9b21) Fix Changelog action (5th attempt)
- [`c9148a3`](https://github.com/maicol07/flarum-ext-sso/commit/c9148a3df21bdf77811ed9ed5f8523649c479562) Debug Changelog action (Part 1)
- [`9e88ba2`](https://github.com/maicol07/flarum-ext-sso/commit/9e88ba2e4e8edc9fc627c6985b7280996700ed87) Debug Changelog action (Part 2)
- [`801fc90`](https://github.com/maicol07/flarum-ext-sso/commit/801fc9073a4c1e06f55abcc0b923153e45db2a47) Missing checkout action
- [`ec11208`](https://github.com/maicol07/flarum-ext-sso/commit/ec11208a9a936b565f1c9f4bb7ffc5b8474d16bc) Fix changelog action branch
- [`b705c4f`](https://github.com/maicol07/flarum-ext-sso/commit/b705c4f391edfc94303e72b44a86de601ac7bbd0) Ensure changelog is saved to file
- [`44e8ccd`](https://github.com/maicol07/flarum-ext-sso/commit/44e8ccd0281475bd9547994092b2eca595ee6fb3) Trying to debug again...
- [`9664c5a`](https://github.com/maicol07/flarum-ext-sso/commit/9664c5a884e04785b96fdf69da091757c65cf48b) Trying to debug again...
- [`c2e6ce4`](https://github.com/maicol07/flarum-ext-sso/commit/c2e6ce45c7b23ef2f42d8c8d99bfba1acb6e03c8) Trying to debug again...
- [`8ab1c6f`](https://github.com/maicol07/flarum-ext-sso/commit/8ab1c6ff262d0645dccb470962aff860e1393ffa) Push CHANGELOG.md back to repo
- [`c009c2e`](https://github.com/maicol07/flarum-ext-sso/commit/c009c2e1b8b93099e06f824e376b27d6cb49a569) Add missing token to push back changes
- [`a10765e`](https://github.com/maicol07/flarum-ext-sso/commit/a10765e7d1900020e21247eff1427d068e52bb81) Add missing commit
- [`5cb1154`](https://github.com/maicol07/flarum-ext-sso/commit/5cb1154d10ee0a86a4a25225316e1a08cde73de6) Add git credentials
- [`8f3d699`](https://github.com/maicol07/flarum-ext-sso/commit/8f3d69952c5565635eddab00f3a4f4963673ef83) Allow to run changelog action manually to set the next version

### Other changes

- [`69b9e7e`](https://github.com/maicol07/flarum-ext-sso/commit/69b9e7e21207a4213b8b4ea096f4777550fb7247) Added more author metadata to `composer.json`
- [`fcd76e6`](https://github.com/maicol07/flarum-ext-sso/commit/fcd76e6dd1bdc7fbeb0617dbcae781b12378c8d5) Added flarum version support badge
- [`7a4ce8c`](https://github.com/maicol07/flarum-ext-sso/commit/7a4ce8c3fd2aa157fe4ea33748f8b359b0dec2b9) **locale:** Delete pl.yml (#11)
- [`5de2a76`](https://github.com/maicol07/flarum-ext-sso/commit/5de2a76cdbb8a2c85c36bd431e50183fda94d13a) **deps:** Moved JWT package to suggestions

<a name="1.10"></a>
## [1.10](https://github.com/maicol07/flarum-ext-sso/compare/1.9...1.10)

> Released on May 22, 2021

### ✨ Features

- [`5485b84`](https://github.com/maicol07/flarum-ext-sso/commit/5485b84fd2cdccb1ac5e892bf82e036d82d5cf39) ✨ Initial compatibility with Flarum 1.0
- [`eda72a0`](https://github.com/maicol07/flarum-ext-sso/commit/eda72a07455daf67a29c3b5b821db9ecff9f3e6c) ✨ Initial compatibility with Flarum 1.0
- [`5e58a02`](https://github.com/maicol07/flarum-ext-sso/commit/5e58a02a9c7d0d06433c730c8e13ec3672b8e5f3) ✨ Compatibility with Flarum 1.0

### 👷 Building scripts changes

- [`987e9f1`](https://github.com/maicol07/flarum-ext-sso/commit/987e9f18802191f30cffc15f6a8bb9191fb569b9) **changelog:** 💚 Fixed changelog generation
- [`17e5cdc`](https://github.com/maicol07/flarum-ext-sso/commit/17e5cdce3311beee0cac6819e930ad5318665745) **changelog:** Added types to changelog generation

### 👷 CI changes

- [`e326ffb`](https://github.com/maicol07/flarum-ext-sso/commit/e326ffb0a279b26854a05f2bd170f4a37ad2671d) **build:** 👷 Added CHANGELOG action

### Other changes

- [`64827c9`](https://github.com/maicol07/flarum-ext-sso/commit/64827c9443ef172ca026c40d54dcfe9a173144be) **deps:** 📌 Pinned jwt library to ^4 due to PHP requirement

### ⏪ Reverts

- [`977b1fe`](https://github.com/maicol07/flarum-ext-sso/commit/977b1fe3196ac11f155f1d47b87df941087a05ce) Revert "chore(deps): 📌 Pinned jwt library to ^4 due to PHP requirement"

<a name="1.9"></a>
## [1.9](https://github.com/maicol07/flarum-ext-sso/compare/1.8.1...1.9)

> Released on April 09, 2021

### ✨ Features

- [`3e033f8`](https://github.com/maicol07/flarum-ext-sso/commit/3e033f8c8d1969152da8250ddcd900b552e76c2d) ✨ Initial compatibility with beta16
- [`bc56ed3`](https://github.com/maicol07/flarum-ext-sso/commit/bc56ed373661a9512b2aba278e0d38feabb4f0d0) ✨ New Login middleware
- [`6c802df`](https://github.com/maicol07/flarum-ext-sso/commit/6c802dff583aa417dc009da4473a6df52b626459) ✨ Allow updating user avatar via `avatarUrl` attribute

### 🐛 Bug Fixes

- [`978e1de`](https://github.com/maicol07/flarum-ext-sso/commit/978e1de28786a2219ec1c6f4b1396d41d31530ea) 🐛 Fixed issue with the Laravel Cookie helper
- [`830def6`](https://github.com/maicol07/flarum-ext-sso/commit/830def6f9e6da958cc3bc82e3e3ebfee742c7ff7) 🐛 Exception when updating user and `avatarUrl` is `null`

### ⚡ Performance Improvements

- [`3cf884f`](https://github.com/maicol07/flarum-ext-sso/commit/3cf884fe7a8b060cba274f46612287415aa1f4c8) ⚡ Improved subscribers and listeners handling

### 👷 Building scripts changes

- [`5ec3529`](https://github.com/maicol07/flarum-ext-sso/commit/5ec3529006686d44caae8a2b84bb0ca53d45a328) 📦 Missing bundled JS
- [`563336b`](https://github.com/maicol07/flarum-ext-sso/commit/563336ba2b8980efee4a60c19dc28540b4bb46b4) 👷 Added CHANGELOG
- [`da6515b`](https://github.com/maicol07/flarum-ext-sso/commit/da6515bdc70ebce4eacc7ebcaf7bcec1fa70fbd0) 💚 Fixed changelog generation
- [`9745f9f`](https://github.com/maicol07/flarum-ext-sso/commit/9745f9f88bef061ab2dbbecb348942f99d1a87ca) **changelog:** 👷 Improved changelog

### Other changes

- [`e0df539`](https://github.com/maicol07/flarum-ext-sso/commit/e0df5393aed028d510bb0fbacc0696b6f17e8b87) Updated composer.json metadata

<a name="1.8.1"></a>
## [1.8.1](https://github.com/maicol07/flarum-ext-sso/compare/1.8...1.8.1)

> Released on January 24, 2021

### ✨ Features

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/5b75af17d7a14fd15970dc0e7227e5e2ac77e0ad"><code>5b75af1</code></a> Allow selecting signing algorithm</summary>

  > - Support changes introduced in JWT Addon v1.1

  </details>
- [`650e369`](https://github.com/maicol07/flarum-ext-sso/commit/650e369567f18dbd156b6db305be9d37d0b36027) Default signing algorithm to Sha256

### 🐛 Bug Fixes

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/d1bc12c2bb9bfa85d38159a1baf8f9957c66cdac"><code>d1bc12c</code></a> Js&#x2F;package.json to reduce vulnerabilities</summary>

  > The following vulnerabilities are fixed with an upgrade:
  > - https://snyk.io/vuln/SNYK-JS-Y18N-1021887

  </details>

### 🔀 Pull Requests

- [`6aa1a9a`](https://github.com/maicol07/flarum-ext-sso/commit/6aa1a9a8196444bba0073e43cdb9e364acbe0e1d) Merge pull request #6 from maicol07/snyk-fix-8ac6c5f6423389c2f10deda46add1e6a

<a name="1.8"></a>
## [1.8](https://github.com/maicol07/flarum-ext-sso/compare/1.7...1.8)

> Released on December 23, 2020

### ✨ Features

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/2b670d389906440d6f4f6f5844e9283f5f04a885"><code>2b670d3</code></a> 💄 New settings page!</summary>

  > - Revamped settings page UI
  > - Added metadata to composer.json
  > - Removed fof/components as no longer used

  </details>
- [`8303d8d`](https://github.com/maicol07/flarum-ext-sso/commit/8303d8d51fc0a034718f42c5aa93bdeec29e21f2) 🎉 Added manage account URL setting

### 🐛 Bug Fixes

- [`62f0ea5`](https://github.com/maicol07/flarum-ext-sso/commit/62f0ea585dc06e4c9b4c65c84f42ac4b56007590) Extending oninit hook and fixing modal redirection
- [`62bd85f`](https://github.com/maicol07/flarum-ext-sso/commit/62bd85f5d5877867b67c6ef827e49ede70f91d23) 📦 Updated compiled files for the previous fix
- [`d567d5d`](https://github.com/maicol07/flarum-ext-sso/commit/d567d5db40e682dfae1f1dd2ba2aaa3d7164a1a0) Login modal not showing when extension is enabled but no login url is set

### 👷 Building scripts changes

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/8e84fad5f827e8f60dcbbf1df87c0ac0e671dd5b"><code>8e84fad</code></a> Added a new build-dev script</summary>

  > - Upgraded dependencies

  </details>

### Other changes

- [`d6cbab3`](https://github.com/maicol07/flarum-ext-sso/commit/d6cbab34c236088a6cc5f9256b1024691dd4233c) Changed settings slugs

### 🔀 Pull Requests

- [`9e074ce`](https://github.com/maicol07/flarum-ext-sso/commit/9e074cebd03195008122be54aeb920116861dcd5) Merge pull request #7 from pedrorezende/master

<a name="1.7"></a>
## [1.7](https://github.com/maicol07/flarum-ext-sso/compare/1.6...1.7)

> Released on November 02, 2020

### ✨ Features

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/a72ee7138b0cdfc16389b0c5d1519fbda2e381ff"><code>a72ee71</code></a> ✨ JWT Validation and login (#FSSOE-15)</summary>

  > - Currently supports validation, login and signup
  > Tracker feature: https://tracker.maicol07.it/issue/FSSOE-15

  </details>

### 🐛 Bug Fixes

- [`1ea3d15`](https://github.com/maicol07/flarum-ext-sso/commit/1ea3d15456e643f893cda609df2e6195f8352143) 🐛 Fix logout (#FSSOE-1)
- [`8f1738d`](https://github.com/maicol07/flarum-ext-sso/commit/8f1738d0a1b5791bafc297f9051e4707b716c7ae) Exceptions
- [`3653ad4`](https://github.com/maicol07/flarum-ext-sso/commit/3653ad425af2daf2d95861e9ed9d2c30b6c35b19) Exception when logging out from Flarum
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/2962c40cc8be81ab6dcd888e37bbb9fb03e93740"><code>2962c40</code></a> Change query param</summary>

  > Due to changes in previous commit

  </details>
- [`da8d2d3`](https://github.com/maicol07/flarum-ext-sso/commit/da8d2d310b55ac1d5eb0f2ff201bb37f63f4ecce) Namespaces not added to composer.json

### 💄 UI & Style

- [`1693bba`](https://github.com/maicol07/flarum-ext-sso/commit/1693bba998db2e3b78f55cb58b3a21fcb81ddbb9) **code:** Added Mithril JSX Key eslint rule

### ♻️ Code Refactoring

- [`09a810f`](https://github.com/maicol07/flarum-ext-sso/commit/09a810f6ce403907929a2c826b7e20f86ca22d1a) :fire: Removed links to the sample-website folder
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/4bf937a5c1d30239664ca750102eca5f3ab74e15"><code>4bf937a</code></a> ♻️ 🎨 Refactored code</summary>

  > - Following PHP CS Fixer
  > - PHP 7.2 requirement added

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/53a83e0e34994522ca613c6d3b7ade6cb4806925"><code>53a83e0</code></a> ♻️ 🎨 Refactored code</summary>

  > - Following PHP CS Fixer
  > - Fixed not using spaces

  </details>
- [`15b4c7b`](https://github.com/maicol07/flarum-ext-sso/commit/15b4c7bb4d1a57b926c147393eef427ae8233824) ♻️ ESLint Refactor
- [`1e67cdc`](https://github.com/maicol07/flarum-ext-sso/commit/1e67cdc6b205408182603f4ec4831d98fb4e2533) ♻️ Refactor code

### Other changes

- [`f5d9bcb`](https://github.com/maicol07/flarum-ext-sso/commit/f5d9bcb9db0e61a5241fa20f73afa8d87fe9863b) 🙈 Updated .gitignore
- [`c57cd9c`](https://github.com/maicol07/flarum-ext-sso/commit/c57cd9c6e516398580f38f2da8ac03f7b6375d40) 🙈 Updated .gitignore
- [`af21cb3`](https://github.com/maicol07/flarum-ext-sso/commit/af21cb335ace2da48c3231dae9001182d2409005) 🙈 Updated .gitignore
- [`a2d7436`](https://github.com/maicol07/flarum-ext-sso/commit/a2d7436f80f087afd79474452e09754080db5539) JWT Token as Bearer Token
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/1c83b9fc753b050d51cb714f2bbf883c6a6cd3d4"><code>1c83b9f</code></a> Compatibility with Beta 14 (Part 1)</summary>

  > DO NOT USE THIS IN PRODUCTION!!! COMPATIBILITY WITH BETA 14 HAS NOT BEEN TESTED YET!

  </details>
- [`18f7c04`](https://github.com/maicol07/flarum-ext-sso/commit/18f7c0416974d4f3e1252aa888fcaa673a29d7d2) 🚚 Renamed ForumFrontend middleware to LogoutMiddleware
- [`148a845`](https://github.com/maicol07/flarum-ext-sso/commit/148a845adad414530ddc7be77a64cecbd34d6330) JS Frontend - Compatibility with beta 14
- [`429f8b2`](https://github.com/maicol07/flarum-ext-sso/commit/429f8b221f5572e65d95086ba5b9f78bc51d22e0) JS Backend - Compatibility with Beta 14
- [`e04659a`](https://github.com/maicol07/flarum-ext-sso/commit/e04659a73fca2873fe4c2b1be8d460cb803091ac) PHP Backend - Removed deprecated methods
- [`5d6859b`](https://github.com/maicol07/flarum-ext-sso/commit/5d6859bb45595e3f31b1241f35981a6d583a626a) Fixed links to docs

### 🔀 Pull Requests

- [`e0412f5`](https://github.com/maicol07/flarum-ext-sso/commit/e0412f5653bfbfabc2e8659bf1cd69792f5a1dea) Merge pull request #3 from maicol07/renovate/configure

<a name="1.6"></a>
## [1.6](https://github.com/maicol07/flarum-ext-sso/compare/1.5...1.6)

> Released on May 13, 2020

### ✨ Features

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/9b26adbba831f6f86ccba6102eb04f645368c055"><code>9b26adb</code></a> Groups setting on signup, update user</summary>

  > Includes a general code style refactor and some fixes for the setGroup features

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/925b83d04bf4d895364872ecbaf331ce72dcb0ef"><code>925b83d</code></a> Password reset</summary>

  > Includes general code style reformat and some  fixes for the pro login feature

  </details>
- [`5a2b8e8`](https://github.com/maicol07/flarum-ext-sso/commit/5a2b8e89f2adc8dcba28c8fa278443e1d20ebdf2) Disable setting groups to admins

### 🐛 Bug Fixes

- [`1949cc3`](https://github.com/maicol07/flarum-ext-sso/commit/1949cc3b9e4320c2d95b3cd122390800c63b2831) Fixed not_authenticated error
- [`796224f`](https://github.com/maicol07/flarum-ext-sso/commit/796224f84a0475b8cc92b01821a7868e42fab74c) #FSSOE-1
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/83631f3b5ddccb7743a49dffa88fe00fdbd4b51a"><code>83631f3</code></a> User can&#x27;t login if his id &gt; 20</summary>

  > * Better getUserList method. Now is public
  > * Changed full parameter to filter (see API doc)

  </details>
- [`f8d187f`](https://github.com/maicol07/flarum-ext-sso/commit/f8d187f60aaed25a40047ff07324aa657948f75a) Added missing class of previous commit
- [`e7d0e89`](https://github.com/maicol07/flarum-ext-sso/commit/e7d0e8971313e22072ebbde8638a98f981cd7168) User can't login if it's not an admin
- [`9e75738`](https://github.com/maicol07/flarum-ext-sso/commit/9e757385b52215fd3f60f9b6eddb2496c541ae0e) Removing PRO key don't deactivate PRO features
- [`db972f0`](https://github.com/maicol07/flarum-ext-sso/commit/db972f08aaed076c89eedb1921722f7aad25f884) Groups were not deleted from user

### ⚡ Performance Improvements

- [`72492b4`](https://github.com/maicol07/flarum-ext-sso/commit/72492b4b1627b1344292ada4bf24e13c065ed1fd) Optimized login times

### 💄 UI & Style

- [`83cbd1e`](https://github.com/maicol07/flarum-ext-sso/commit/83cbd1e7b23e562a88cba0a4958d2c0928cd39f1) Rearranged code

### ♻️ Code Refactoring

- [`f7d2547`](https://github.com/maicol07/flarum-ext-sso/commit/f7d25475ef6c19eed7f1678e3ebb2725804762d9) :recycle: Deleted unused file

### Other changes

- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/9cf664d0ad1315544f64b05f7abd64655ac981fc"><code>9cf664d</code></a> Slug rename</summary>

  > Plugin slug has been renamed to sso-flarum.
  > Naming conventions from now on:
  > - Files: prefix-flarum-sso-suffix.ext
  > - Options names, ids or function names: prefix_flarum_sso_plugin_suffix
  > - Slugs, text domain and other slug-related strings: sso-flarum with eventually a prefix, suffix or extension

  </details>
- [`278802c`](https://github.com/maicol07/flarum-ext-sso/commit/278802cbebc10043eff758716cbcdcb857ba285a) Silenced error on login form
- [`29dfe1f`](https://github.com/maicol07/flarum-ext-sso/commit/29dfe1f0e5a232d5726db79227ced7e5102d2d37) :pushpin: Updated Flarum version

<a name="1.5"></a>
## [1.5](https://github.com/maicol07/flarum-ext-sso/compare/1.4.6...1.5)

> Released on April 08, 2020

### ✨ Features

- [`a35a3c6`](https://github.com/maicol07/flarum-ext-sso/commit/a35a3c6b181d6e69a4cbddaf3e45a94406f62c53) Addded insecure mode and groups setting

### Other changes

- [`d7ca1d1`](https://github.com/maicol07/flarum-ext-sso/commit/d7ca1d12aa8ddf4afe2b3415aae45083187ff4dd) New WordPress plugin
- [`a680c9d`](https://github.com/maicol07/flarum-ext-sso/commit/a680c9d7c1f74476d565b55cd2019fabd88ef6d3) Removed json extension requirement
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/5022e6addee102bbbecd4f94f632ec04d709b421"><code>5022e6a</code></a> Release 1.0</summary>

  > - BREAKING CHANGE! PHP 7+ required
  > - BREAKING CHANGE! New request system: now using the great Flagrow API client
  > - New Cookie management: now using the awesome Cookie library by Delight-im
  > - New option: insecure mode (principally for local development, read in docs for more)
  > - Added groups settings for users: you can now set a group for a user and, if doesn't exists, it will be created!
  > - BREAKING CHANGE! Deleted sendRequest and get methods as no more used.
  > - Code and performance improvements
  > - Various fixes (see also the bug tracker)

  </details>
- <details><summary><a href="https://github.com/maicol07/flarum-ext-sso/commit/908402c201596424e34f5ef320bea340347c603f"><code>908402c</code></a> Release 1.0</summary>

  > - Completely new WordPress plugin!
  > - Settings page
  > - PRO features (read more on docs)
  > - In the nearby future will be published in the WordPress Plugins Directory!

  </details>

<a name="1.4.6"></a>
## [1.4.6](https://github.com/maicol07/flarum-ext-sso/compare/1.4.5...1.4.6)

> Released on March 09, 2020

### Other changes

- [`59be4e6`](https://github.com/maicol07/flarum-ext-sso/commit/59be4e6efdc954a16faed2bddc97a65fa6421131) Allow installations on beta12

<a name="1.4.5"></a>
## [1.4.5](https://github.com/maicol07/flarum-ext-sso/compare/1.4.4...1.4.5)

> Released on February 06, 2020

### 🐛 Bug Fixes

- [`dc1345d`](https://github.com/maicol07/flarum-ext-sso/commit/dc1345d13a42125afcc13976fd1e10f62ffc3963) Missing import of AddFofComponents

<a name="1.4.4"></a>
## [1.4.4](https://github.com/maicol07/flarum-ext-sso/compare/1.4.3...1.4.4)

> Released on February 05, 2020

### 🐛 Bug Fixes

- [`890b15b`](https://github.com/maicol07/flarum-ext-sso/commit/890b15b3d29d81fbf5ea0b07eb7f7e88ceef0859) **admin:** Settings modal couldn't be opened

<a name="1.3.0"></a>
## 1.3.0

> Released on October 13, 2019

### 🔀 Pull Requests

- [`cb48499`](https://github.com/maicol07/flarum-ext-sso/commit/cb484991a1c62fbf890f0e86c8e3cbb98845b3a4) Merge pull request #2 from zinsserzh/cleanSettings
- [`d3270ba`](https://github.com/maicol07/flarum-ext-sso/commit/d3270ba51cd7e9b021d140cd540fa857797812eb) Merge pull request #10 from glombers/patch-1
- [`0bcbe5c`](https://github.com/maicol07/flarum-ext-sso/commit/0bcbe5c0cfa847c4bbefea7fae6fde9d52734415) Merge pull request #12 from sampoyigi/master

