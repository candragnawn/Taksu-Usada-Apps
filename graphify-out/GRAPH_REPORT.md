# Graph Report - Taksu-Usada-Apps  (2026-12-10)

## Corpus Check
- 144 files · ~62,700 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 26 file(s) not represented in the graph (top: (none) 19, .ttf 4, .example 1)

## Summary
- 1909 nodes · 3413 edges · 106 communities (67 shown, 39 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 71 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `057fd2cf`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ui.dart
- kb_crud_screen.dart
- composer.json
- package:flutter/material.dart
- Illuminate\Database\Schema\Blueprint
- common.dart
- verification.dart
- cek_dulu_screen.dart
- theme.dart
- State
- home_screen.dart
- marketplace_screen.dart
- product_detail_screen.dart
- api.dart
- umkm_product_form_screen.dart
- admin_shell.dart
- assets.dart
- Illuminate\Database\Eloquent\Relations\BelongsTo
- ../core/theme.dart
- checkout_screen.dart
- StatelessWidget
- pubspec.yaml
- education_screen.dart
- Illuminate\Http\Request
- Illuminate\Database\Eloquent\Model
- CekDuluController.php
- admin_products_screen.dart
- practitioner_shell.dart
- Practitioner
- .ok
- safety_matrix_screen.dart
- AuthState
- CatalogController.php
- umkm_shell.dart
- bootstrap/app.php
- cart_state.dart
- UmkmController.php
- auth_state.dart
- ../../widgets/common.dart
- UmkmController
- .parse
- conditions_picker.dart
- onboarding_screen.dart
- practitioner_detail_screen.dart
- article_detail_screen.dart
- edit_profile_screen.dart
- login_screen.dart
- admin_partners_screen.dart
- VerificationService
- Product
- main.dart
- admin_curation_screen.dart
- user_shell.dart
- api.php
- TaksuFlowTest.php
- product_card.dart
- J
- Order
- register_screen.dart
- expect
- format.dart
- User
- ArrayDataSource
- DataSource
- KnowledgeBaseController
- setup_platforms.dart
- account_screen.dart
- Herb
- HerbMatcher
- .normalize
- run_engine_selftest.php
- ShimExpectation
- CekDuluEngine
- Taksu Usada — Design system v2
- Taksu Usada — Backend (Laravel 11)
- Verification.php
- .check
- .update
- EloquentDataSource
- KnowledgeBaseSeeder.php
- rules
- AppServiceProvider
- LabelingChecker
- Taksu Usada — Aplikasi Flutter
- widget_test.dart
- CustomPainter
- TestCase.php
- ApiException
- KbCrudScreen
- KbFormScreen

## God Nodes (most connected - your core abstractions)
1. `AuthState` - 56 edges
2. `Product` - 33 edges
3. `Controller` - 30 edges
4. `VerificationService` - 25 edges
5. `User` - 22 edges
6. `UmkmController` - 21 edges
7. `J` - 21 edges
8. `Practitioner` - 18 edges
9. `Verification` - 18 edges
10. `expect()` - 17 edges

## Surprising Connections (you probably didn't know these)
- `Perubahan dari versi lama` --references--> `Consultation`  [INFERRED]
  README.md → backend/app/Models/Consultation.php
- `{closure#2}()` --calls--> `expect()`  [INFERRED]
  backend/tests/Feature/TaksuFlowTest.php → backend/tests/run_engine_selftest.php
- `{closure#6}()` --calls--> `expect()`  [INFERRED]
  backend/tests/Feature/TaksuFlowTest.php → backend/tests/run_engine_selftest.php
- `{closure#7}()` --calls--> `expect()`  [INFERRED]
  backend/tests/Feature/TaksuFlowTest.php → backend/tests/run_engine_selftest.php
- `{closure#10}()` --calls--> `expect()`  [INFERRED]
  backend/tests/Feature/TaksuFlowTest.php → backend/tests/run_engine_selftest.php

## Import Cycles
- None detected.

## Communities (106 total, 39 thin omitted)

### Community 0 - "ui.dart"
Cohesion: 0.04
Nodes (46): action, alignment, angle, aspectRatio, borderRadius, bottomRadius, build, _c (+38 more)

### Community 1 - "kb_crud_screen.dart"
Cohesion: 0.04
Nodes (49): articles, build, _buildField, categories, claimRules, conditions, config, createState (+41 more)

### Community 2 - "composer.json"
Cohesion: 0.04
Nodes (47): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+39 more)

### Community 3 - "package:flutter/material.dart"
Cohesion: 0.06
Nodes (30): build, createState, _future, _load, build, createState, _future, _load (+22 more)

### Community 4 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.08
Nodes (25): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#1}() (+17 more)

### Community 5 - "common.dart"
Cohesion: 0.05
Nodes (41): action, build, _busy, BusyButton, _BusyButtonState, children, color, confirmDialog (+33 more)

### Community 6 - "verification.dart"
Cohesion: 0.04
Nodes (43): animate, build, _c, children, code, color, compact, createState (+35 more)

### Community 7 - "cek_dulu_screen.dart"
Cohesion: 0.05
Nodes (34): _aiEnabled, auth, busy, _c, CekDuluScreen, _CekDuluScreenState, _confidence, _Corners (+26 more)

### Community 8 - "theme.dart"
Cohesion: 0.05
Nodes (34): AppConfig, _fromEnv, timeout, AppColors, body, buildTheme, caption, caution (+26 more)

### Community 9 - "State"
Cohesion: 0.07
Nodes (38): ScanHero, _ScanHeroState, HistoryScreen, _HistoryScreenState, HerbDetailScreen, _HerbDetailScreenState, MyConsultationsScreen, _MyConsultationsScreenState (+30 more)

### Community 10 - "home_screen.dart"
Cohesion: 0.05
Nodes (34): article, ArticleCard, articles, auth, categories, _ConditionsStrip, createState, _Footer (+26 more)

### Community 11 - "marketplace_screen.dart"
Cohesion: 0.05
Nodes (33): _applyRequest, build, _categories, category, createState, _debounce, dispose, _error (+25 more)

### Community 12 - "product_detail_screen.dart"
Cohesion: 0.06
Nodes (34): _addToCart, _CircleButton, _CircleCart, _conditionsUsed, createState, _future, icon, _image (+26 more)

### Community 13 - "api.dart"
Cohesion: 0.06
Nodes (27): api, ApiClient, ApiResponse, data, _defaultMessage, delete, errors, field (+19 more)

### Community 14 - "umkm_product_form_screen.dart"
Cohesion: 0.06
Nodes (29): build, _c, _categories, _categoryId, child, createState, dispose, _editing (+21 more)

### Community 15 - "admin_shell.dart"
Cohesion: 0.07
Nodes (25): _AdminAccount, adminAppBar, _AdminDashboard, _AdminDashboardState, AdminMenuButton, AdminShell, _AdminShellState, count (+17 more)

### Community 16 - "assets.dart"
Cohesion: 0.06
Nodes (30): apotekAlam, article, bali, banners, batik, boreh, category, herb (+22 more)

### Community 17 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.09
Nodes (11): {closure#1}(), {closure#1}(), {closure#2}(), Consultation, CurationItem, OrderItem, Data yang wajib diganti sebelum dipakai publik, Novelty: verifikator terintegrasi (+3 more)

### Community 18 - "../core/theme.dart"
Cohesion: 0.08
Nodes (20): build, CekDuluResultScreen, initial, openByUuid, _report, build, _cancel, consultationColor (+12 more)

### Community 19 - "checkout_screen.dart"
Cohesion: 0.08
Nodes (24): build, CartScreen, _address, build, CheckoutScreen, _CheckoutScreenState, _city, createState (+16 more)

### Community 20 - "StatelessWidget"
Cohesion: 0.07
Nodes (28): EmptyView, ErrorView, FutureView, InfoBox, KeyValue, LoadingView, NetImage, StatusPill (+20 more)

### Community 21 - "pubspec.yaml"
Cohesion: 0.07
Nodes (28): dependencies, flutter, http, image_picker, intl, provider, shared_preferences, url_launcher (+20 more)

### Community 22 - "education_screen.dart"
Cohesion: 0.08
Nodes (22): _ArticlesTab, _ArticlesTabState, build, _categories, _category, createState, _debounce, dispose (+14 more)

### Community 23 - "Illuminate\Http\Request"
Cohesion: 0.18
Nodes (3): AdminCurationController, AdminPartnerController, Controller

### Community 24 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.11
Nodes (10): {closure#2}(), {closure#4}(), {closure#12}(), Category, ClaimRule, Condition, SafetyEntry, {closure#1}() (+2 more)

### Community 25 - "CekDuluController.php"
Cohesion: 0.13
Nodes (7): CekDuluController, {closure#1}(), Verification, AlternativeFinder, LabelExtractor, Composition, collect()

### Community 26 - "admin_products_screen.dart"
Cohesion: 0.08
Nodes (26): AdminProductReviewScreen, _AdminProductReviewScreenState, AdminProductsScreen, _AdminProductsScreenState, _approve, _ApproveSheet, _ApproveSheetState, build (+18 more)

### Community 27 - "practitioner_shell.dart"
Cohesion: 0.08
Nodes (24): c, _complete, _ConsultationCard, _ConsultationsTab, _ConsultationsTabState, createState, dispose, _filters (+16 more)

### Community 28 - "Practitioner"
Cohesion: 0.09
Nodes (7): {closure#1}(), {closure#2}(), {closure#19}(), Practitioner, {closure#2}(), UmkmProfile, GET /()

### Community 29 - ".ok"
Cohesion: 0.14
Nodes (4): AuthController, CatalogController, ConsultationController, OrderController

### Community 30 - "safety_matrix_screen.dart"
Cohesion: 0.08
Nodes (26): _abbr, build, cell, _CellChip, _CellEditor, _CellEditorState, color, condition (+18 more)

### Community 31 - "AuthState"
Cohesion: 0.11
Nodes (23): build, build, build, CekAmanScreen, _CekAmanScreenState, _check, createState, dispose (+15 more)

### Community 32 - "CatalogController.php"
Cohesion: 0.10
Nodes (4): {closure#13}(), {closure#16}(), {closure#2}(), Article

### Community 33 - "umkm_shell.dart"
Cohesion: 0.09
Nodes (21): _c, context, createState, dispose, _form, _future, icon, _index (+13 more)

### Community 34 - "bootstrap/app.php"
Cohesion: 0.13
Nodes (9): EnsureRole, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+1 more)

### Community 35 - "cart_state.dart"
Cohesion: 0.09
Nodes (20): add, CartItem, clear, count, fromJson, imageUrl, init, items (+12 more)

### Community 36 - "UmkmController.php"
Cohesion: 0.11
Nodes (4): {closure#2}(), {closure#2}(), {closure#3}(), Media

### Community 37 - "auth_state.dart"
Cohesion: 0.10
Nodes (19): _applySession, _clear, conditions, _guestConditions, _guestConditionsKey, init, isLoggedIn, login (+11 more)

### Community 38 - "../../widgets/common.dart"
Cohesion: 0.10
Nodes (15): build, createState, _future, _load, _reload, _type, verificationUuid, build (+7 more)

### Community 40 - ".parse"
Cohesion: 0.14
Nodes (6): {closure#5}(), {closure#1}(), IllegalProduct, RegistryEntry, NieParser, DemoSeeder

### Community 41 - "conditions_picker.dart"
Cohesion: 0.11
Nodes (14): build, codes, ConditionNamesText, _ConditionsSheet, _ConditionsSheetState, createState, empty, _future (+6 more)

### Community 42 - "onboarding_screen.dart"
Cohesion: 0.11
Nodes (16): build, createState, dispose, _finish, image, OnboardingScreen, _OnboardingScreenState, onDone (+8 more)

### Community 43 - "practitioner_detail_screen.dart"
Cohesion: 0.11
Nodes (13): _attach, build, _complaint, createState, _date, dispose, _mode, _pickDate (+5 more)

### Community 44 - "article_detail_screen.dart"
Cohesion: 0.12
Nodes (14): ArticleDetailScreen, _ArticleDetailScreenState, body, build, color, createState, footer, _future (+6 more)

### Community 45 - "edit_profile_screen.dart"
Cohesion: 0.12
Nodes (16): build, _confirm, createState, _current, dispose, EditProfileScreen, _EditProfileScreenState, _email (+8 more)

### Community 46 - "login_screen.dart"
Cohesion: 0.12
Nodes (15): build, createState, dispose, _email, _error, false, _form, LoginScreen (+7 more)

### Community 47 - "admin_partners_screen.dart"
Cohesion: 0.12
Nodes (13): AdminPartnersScreen, _AdminPartnersScreenState, _base, build, createState, _decide, _future, _isUmkm (+5 more)

### Community 48 - "VerificationService"
Cohesion: 0.15
Nodes (3): AdminProductController, VerificationService, {closure#1}()

### Community 49 - "Product"
Cohesion: 0.18
Nodes (6): {closure#1}(), {closure#9}(), {closure#2}(), {closure#1}(), {closure#1}(), Product

### Community 50 - "main.dart"
Cohesion: 0.12
Nodes (9): build, createState, initState, main, RootGate, _RootGateState, _showOnboarding, _Splash (+1 more)

### Community 51 - "admin_curation_screen.dart"
Cohesion: 0.13
Nodes (15): _addToRegistry, AdminCurationScreen, _AdminCurationScreenState, AdminOrdersScreen, _AdminOrdersScreenState, build, createState, _future (+7 more)

### Community 52 - "user_shell.dart"
Cohesion: 0.13
Nodes (8): color, createState, _go, _index, _ScanIcon, selected, UserShell, _UserShellState

### Community 54 - "TaksuFlowTest.php"
Cohesion: 0.13
Nodes (5): {closure#10}(), {closure#2}(), {closure#4}(), {closure#6}(), {closure#7}()

### Community 55 - "product_card.dart"
Cohesion: 0.12
Nodes (12): columnsFor, onTap, product, ProductCard, ProductGrid, products, ProductShelf, score (+4 more)

### Community 56 - "J"
Cohesion: 0.12
Nodes (14): boolean, date, dbl, has, integer, intOrNull, isEmpty, J (+6 more)

### Community 57 - "Order"
Cohesion: 0.19
Nodes (7): {closure#2}(), {closure#1}(), {closure#3}(), {closure#4}(), {closure#4}(), {closure#1}(), Order

### Community 58 - "register_screen.dart"
Cohesion: 0.14
Nodes (12): build, _c, createState, dispose, _error, _field, _form, _practitionerType (+4 more)

### Community 59 - "expect"
Cohesion: 0.43
Nodes (12): expect(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+4 more)

### Community 60 - "format.dart"
Cohesion: 0.14
Nodes (12): evidenceLabels, h, m, _months, partnerStatusLabels, practitionerTypeLabels, productStatusLabels, productTypeLabels (+4 more)

### Community 65 - "setup_platforms.dart"
Cohesion: 0.17
Nodes (10): _android, buffer, camera, entries, file, internet, _ios, main (+2 more)

### Community 66 - "account_screen.dart"
Cohesion: 0.18
Nodes (3): AboutCard, AccountScreen, _push

### Community 67 - "Herb"
Cohesion: 0.22
Nodes (4): {closure#3}(), Herb, {closure#2}(), {closure#2}()

### Community 73 - "Taksu Usada — Design system v2"
Cohesion: 0.20
Nodes (9): Bentuk & ruang, Brief, Concept card, Gerak, Keputusan, Palet (dipertahankan dari desain tim), Pola e-commerce yang dipakai, Taksu Usada — Design system v2 (+1 more)

### Community 74 - "Taksu Usada — Backend (Laravel 11)"
Cohesion: 0.22
Nodes (8): Akun demo (kata sandi: `password`), Deploy (Railway/VPS), Menjalankan (lokal), Pengujian, Pindai Kemasan (opsional), Ringkasan endpoint (`/api`), Struktur penting, Taksu Usada — Backend (Laravel 11)

### Community 80 - "rules"
Cohesion: 0.29
Nodes (6): include, linter, rules, prefer_const_constructors, prefer_const_literals_to_create_immutables, use_build_context_synchronously

### Community 86 - "Taksu Usada — Aplikasi Flutter"
Cohesion: 0.40
Nodes (4): Menjalankan, Struktur, Taksu Usada — Aplikasi Flutter, Tampilan (v2.1)

### Community 88 - "CustomPainter"
Cohesion: 0.50
Nodes (3): _CornerPainter, _SprigPainter, _SealPainter

## Knowledge Gaps
- **771 isolated node(s):** `ApiResponse`, `UploadFile`, `ApiClient`, `message`, `statusCode` (+766 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1070 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **39 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `J` connect `J` to `kb_crud_screen.dart`, `umkm_shell.dart`, `package:flutter/material.dart`, `auth_state.dart`, `verification.dart`, `home_screen.dart`, `practitioner_detail_screen.dart`, `article_detail_screen.dart`, `api.dart`, `umkm_product_form_screen.dart`, `admin_shell.dart`, `product_detail_screen.dart`, `../core/theme.dart`, `product_card.dart`, `admin_products_screen.dart`, `practitioner_shell.dart`, `safety_matrix_screen.dart`, `AuthState`?**
  _High betweenness centrality (0.017) - this node is a cross-community bridge._
- **What connects `ApiResponse`, `UploadFile`, `ApiClient` to the rest of the system?**
  _771 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ui.dart` be split into smaller, more focused modules?**
  _Cohesion score 0.04 - nodes in this community are weakly interconnected._
- **Why does `AuthState` connect `AuthState` to `umkm_shell.dart`, `account_screen.dart`, `auth_state.dart`, `cek_dulu_screen.dart`, `State`, `home_screen.dart`, `marketplace_screen.dart`, `product_detail_screen.dart`, `edit_profile_screen.dart`, `login_screen.dart`, `admin_shell.dart`, `main.dart`, `checkout_screen.dart`, `register_screen.dart`, `practitioner_shell.dart`?**
  _High betweenness centrality (0.009) - this node is a cross-community bridge._
- **Should `kb_crud_screen.dart` be split into smaller, more focused modules?**
  _Cohesion score 0.04 - nodes in this community are weakly interconnected._
- **Why does `VerificationService` connect `VerificationService` to `CatalogController.php`, `UmkmController.php`, `UmkmController`, `.parse`, `api.php`, `CekDuluController.php`, `.ok`?**
  _High betweenness centrality (0.008) - this node is a cross-community bridge._
- **Should `composer.json` be split into smaller, more focused modules?**
  _Cohesion score 0.041666666666666664 - nodes in this community are weakly interconnected._