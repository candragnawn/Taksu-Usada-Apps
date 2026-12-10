import 'package:flutter/foundation.dart';

/// Alamat API backend Laravel.
///
/// Atur saat menjalankan / build:
///   flutter run --dart-define=API_BASE_URL=http://192.168.1.10:8000/api
///   flutter build apk --release --dart-define=API_BASE_URL=https://domain-railway/api
///
/// Bawaan debug: emulator Android memakai 10.0.2.2, web/desktop memakai localhost.
class AppConfig {
  static const String _fromEnv = String.fromEnvironment('API_BASE_URL');

  static String get apiBaseUrl {
    if (_fromEnv.isNotEmpty) return _fromEnv;
    if (kDebugMode && kIsWeb) return 'http://localhost:8000/api';
    if (kDebugMode && defaultTargetPlatform != TargetPlatform.android) return 'http://localhost:8000/api';
    return 'http://10.0.2.2:8000/api';
  }

  static const Duration timeout = Duration(seconds: 40);
}
