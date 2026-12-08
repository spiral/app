# Changelog

## [4.3.1](https://github.com/spiral/app/compare/4.3.0...4.3.1) (2026-12-08)


### Bug Fixes

* resolve the installer choice before running the generators ([#181](https://github.com/spiral/app/issues/181)) ([d9fe2a3](https://github.com/spiral/app/commit/d9fe2a39712643e83146d7a9bcd432cf72ded939))

## [4.3.0](https://github.com/spiral/app/compare/4.2.0...4.3.0) (2026-12-07)


### Features

* choose between RoadRunner and Rapira as the application server of the Web preset ([#177](https://github.com/spiral/app/issues/177)) ([69264e8](https://github.com/spiral/app/commit/69264e889919742a7cb6da428552d1fb20802b09))
* **twig:** install spiral/twig-bridge 3.x ([#176](https://github.com/spiral/app/issues/176)) ([021c5da](https://github.com/spiral/app/commit/021c5da360f305261dbead1ad03b48308ce4aa3a))

## [4.2.0](https://github.com/spiral/app/compare/4.1.0...4.2.0) (2026-11-26)


### Features

* add `composer serve:dev` with Buggregator Trap and production settings to `composer serve` ([#172](https://github.com/spiral/app/issues/172)) ([cd77e84](https://github.com/spiral/app/commit/cd77e840951ef532b8ff06ded5ab2f7d2509a98f))
* add the `remote` log channel and send the logs to Buggregator Trap with `composer serve:dev` ([#174](https://github.com/spiral/app/issues/174)) ([87463e0](https://github.com/spiral/app/commit/87463e0a99fa53d9741ad2dfa54ca4ae677e53da))


### Bug Fixes

* run the RoadRunner binary from the serve scripts instead of the roadrunner/cli command ([cd77e84](https://github.com/spiral/app/commit/cd77e840951ef532b8ff06ded5ab2f7d2509a98f))


### Documentation

* add the Discord badge to the READMEs ([cd77e84](https://github.com/spiral/app/commit/cd77e840951ef532b8ff06ded5ab2f7d2509a98f))

## [4.1.0](https://github.com/spiral/app/compare/4.0.1...4.1.0) (2026-11-26)


### Features

* **cycle:** boot Cycle ORM from the application ORMBootloader ([#170](https://github.com/spiral/app/issues/170)) ([3554647](https://github.com/spiral/app/commit/35546472e3bf412d0dfdb40dae833f8ae2106503))
* **cycle:** install cycle/entity-behavior and cycle/transaction ([3554647](https://github.com/spiral/app/commit/35546472e3bf412d0dfdb40dae833f8ae2106503))

## [4.0.1](https://github.com/spiral/app/compare/4.0.0...4.0.1) (2026-11-26)


### Bug Fixes

* align the installed application and the READMEs with master ([#167](https://github.com/spiral/app/issues/167)) ([b1d8218](https://github.com/spiral/app/commit/b1d8218e45883a4580c1fc4e940a040a8ae259e8))

## [4.0.0](https://github.com/spiral/app/compare/3.9.0...4.0.0) (2026-11-25)


### ⚠ BREAKING CHANGES

* **grpc:** grpc:generate needs buf, protoc and protoc-gen-php-grpc from dload.xml instead of rr download-protoc-binary; binaryPath in app/config/grpc.php is replaced by bufPath, protocPath and pluginPath.
* move to RoadRunner 3 and spiral/roadrunner-bridge 5
generated applications need RoadRunner 3 and use spiral/roadrunner-bridge 5 with the roadrunner/* packages (roadrunner/cli, roadrunner/grpc) instead of spiral/roadrunner-*.

### Features

* add the `composer serve` script ([030d871](https://github.com/spiral/app/commit/030d87130992fa83f4567d852a85a446f625d03f))
* answer the installer questions from SPIRAL_INSTALLER_ANSWERS ([030d871](https://github.com/spiral/app/commit/030d87130992fa83f4567d852a85a446f625d03f))
* download RoadRunner with DLoad: dload.xml lists rr ^3.0 and the installer runs dload get instead of rr get-binary ([aac4cb3](https://github.com/spiral/app/commit/aac4cb3e1e2ac1610443e9e99164098d43de57a5))
* **grpc:** generate gRPC code with buf ([aac4cb3](https://github.com/spiral/app/commit/aac4cb3e1e2ac1610443e9e99164098d43de57a5))
* install llm/skills with .agents/skills and .claude/skills ([aac4cb3](https://github.com/spiral/app/commit/aac4cb3e1e2ac1610443e9e99164098d43de57a5))
* move to RoadRunner 3 and spiral/roadrunner-bridge 5 ([aac4cb3](https://github.com/spiral/app/commit/aac4cb3e1e2ac1610443e9e99164098d43de57a5))
* offer Temporal again with spiral/temporal-bridge 3.4 ([aac4cb3](https://github.com/spiral/app/commit/aac4cb3e1e2ac1610443e9e99164098d43de57a5))
* ship Stempler error pages and the spiralVersion and phpVersion directives ([030d871](https://github.com/spiral/app/commit/030d87130992fa83f4567d852a85a446f625d03f))
* support PHP 8.2 to 8.5 ([aac4cb3](https://github.com/spiral/app/commit/aac4cb3e1e2ac1610443e9e99164098d43de57a5))


### Bug Fixes

* **grpc:** call services through spiral/grpc-client ([aac4cb3](https://github.com/spiral/app/commit/aac4cb3e1e2ac1610443e9e99164098d43de57a5))
* **grpc:** point RoadRunner at the proto file of the gRPC skeleton ([aac4cb3](https://github.com/spiral/app/commit/aac4cb3e1e2ac1610443e9e99164098d43de57a5))
* hide development hints in the error pages in production ([030d871](https://github.com/spiral/app/commit/030d87130992fa83f4567d852a85a446f625d03f))
* inject ViewsInterface into HomeController and type UuidTypecast values for Psalm 7.20 ([aac4cb3](https://github.com/spiral/app/commit/aac4cb3e1e2ac1610443e9e99164098d43de57a5))
* set the application description and sort the packages in composer.json ([030d871](https://github.com/spiral/app/commit/030d87130992fa83f4567d852a85a446f625d03f))


### Dependencies

* bump Spiral to 3.18, cycle-bridge to 2.13, doctrine/collections to 3, illuminate/collections to 13 and Psalm to 7 ([aac4cb3](https://github.com/spiral/app/commit/aac4cb3e1e2ac1610443e9e99164098d43de57a5))
