import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import 'core/assets.dart';
import 'core/config.dart';
import 'core/theme.dart';
import 'screens/admin/admin_shell.dart';
import 'screens/auth/login_screen.dart';
import 'screens/auth/onboarding_screen.dart';
import 'screens/practitioner/practitioner_shell.dart';
import 'screens/umkm/umkm_shell.dart';
import 'screens/user/user_shell.dart';
import 'state/auth_state.dart';
import 'state/cart_state.dart';
import 'widgets/ui.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  runApp(
    MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthState()..init()),
        ChangeNotifierProvider(create: (_) => CartState()..init()),
      ],
      child: const TaksuUsadaApp(),
    ),
  );
}

class TaksuUsadaApp extends StatelessWidget {
  const TaksuUsadaApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Taksu Usada',
      debugShowCheckedModeBanner: false,
      theme: buildTheme(),
      home: const RootGate(),
    );
  }
}

/// Menentukan tampilan berdasarkan peran: pengguna/tamu, UMKM, praktisi, atau admin kurasi.
class RootGate extends StatefulWidget {
  const RootGate({super.key});

  @override
  State<RootGate> createState() => _RootGateState();
}

class _RootGateState extends State<RootGate> {
  bool? _showOnboarding;

  @override
  void initState() {
    super.initState();
    if (AppConfig.adminPortal) {
      _showOnboarding = false;
      return;
    }
    OnboardingScreen.shouldShow().then((v) {
      if (mounted) setState(() => _showOnboarding = v);
    });
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthState>();

    if (!auth.ready || _showOnboarding == null) return const _Splash();

    if (!auth.isLoggedIn) {
      if (AppConfig.adminPortal) {
        return const LoginScreen(
          key: ValueKey('portal-login'),
          reason: 'Portal Admin, UMKM & Praktisi Taksu Usada — masuk untuk input produk & kurasi.',
        );
      }
      if (_showOnboarding!) {
        return OnboardingScreen(onDone: () => setState(() => _showOnboarding = false));
      }
      return const UserShell(key: ValueKey('guest'));
    }

    switch (auth.role) {
      case 'admin':
        return const AdminShell(key: ValueKey('admin'));
      case 'umkm':
        return const UmkmShell(key: ValueKey('umkm'));
      case 'practitioner':
        return const PractitionerShell(key: ValueKey('practitioner'));
      default:
        if (AppConfig.adminPortal) {
          return const _PortalRestrictedScreen();
        }
        return const UserShell(key: ValueKey('user'));
    }
  }
}

class _PortalRestrictedScreen extends StatelessWidget {
  const _PortalRestrictedScreen();

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthState>();
    final email = auth.user?.str('email') ?? '';
    return Scaffold(
      body: Center(
        child: ConstrainedBox(
          constraints: const BoxConstraints(maxWidth: 420),
          child: Padding(
            padding: const EdgeInsets.all(24),
            child: Card(
              child: Padding(
                padding: const EdgeInsets.all(24),
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(Icons.admin_panel_settings_outlined, size: 52, color: AppColors.primary),
                    const SizedBox(height: 12),
                    const Text(
                      'Portal Khusus Admin & Mitra',
                      textAlign: TextAlign.center,
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.w800),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'Akun $email terdaftar sebagai Pembeli. Silakan keluar lalu masuk menggunakan akun UMKM (input produk), Admin Kurasi, atau Praktisi.',
                      textAlign: TextAlign.center,
                      style: const TextStyle(color: Colors.black54, height: 1.4),
                    ),
                    const SizedBox(height: 20),
                    FilledButton.icon(
                      onPressed: () => context.read<AuthState>().logout(),
                      icon: const Icon(Icons.logout),
                      label: const Text('Keluar & Ganti Akun'),
                    ),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}

class _Splash extends StatelessWidget {
  const _Splash();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: BatikBackground(
        child: Center(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Container(
                width: 112,
                height: 112,
                padding: const EdgeInsets.all(16),
                decoration: const BoxDecoration(color: Colors.white, shape: BoxShape.circle),
                child: Image.asset(Img.logo, semanticLabel: 'Taksu Usada'),
              ),
              const SizedBox(height: 18),
              const Text(
                'Taksu Usada',
                style: TextStyle(color: Colors.white, fontSize: 26, fontWeight: FontWeight.w900, letterSpacing: -0.5),
              ),
              const SizedBox(height: 8),
              Image.asset(Img.omSwastyastuPutih, height: 26, excludeFromSemantics: true),
              const SizedBox(height: 28),
              const SizedBox(
                width: 26,
                height: 26,
                child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2.5),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
