import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/auth_provider.dart';
import '../../core/language_provider.dart';
import '../auth/login_screen.dart';
import 'language_selection_screen.dart';
import 'support_help_screen.dart';

class AppSettingsScreen extends StatelessWidget {
  const AppSettingsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final languageProvider = Provider.of<LanguageProvider>(context);
    final authProvider = Provider.of<AuthProvider>(context);

    final currentLanguage =
        _getLanguageName(languageProvider.currentLocale.languageCode);

    return Scaffold(
      backgroundColor: const Color(0xFFF2F2F7),
      appBar: AppBar(
        backgroundColor: const Color(0xFFF2F2F7).withValues(alpha: 0.9),
        elevation: 0,
        leading: TextButton(
          onPressed: () => Navigator.pop(context),
          child: const Row(
            children: [
              Icon(Icons.arrow_back_ios_new,
                  size: 18, color: Color(0xFF135BEC)),
              SizedBox(width: 4),
              Text('Back',
                  style: TextStyle(color: Color(0xFF135BEC), fontSize: 16)),
            ],
          ),
        ),
        leadingWidth: 80,
        title: const Text(
          'Settings',
          style: TextStyle(
            color: Color(0xFF111318),
            fontSize: 18,
            fontWeight: FontWeight.bold,
          ),
        ),
        centerTitle: true,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildSectionHeader('General'),
            _buildSettingsContainer([
              _buildSettingsItem(
                icon: Icons.language,
                title: 'Language',
                value: currentLanguage,
                onTap: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                        builder: (_) => const LanguageSelectionScreen()),
                  );
                },
              ),
              _buildDivider(),
              _buildSettingsItem(
                icon: Icons.dark_mode_outlined,
                title: 'Appearance',
                value: 'System',
                onTap: () {},
              ),
            ]),
            _buildSectionHeader('Account'),
            _buildSettingsContainer([
              _buildSettingsItem(
                icon: Icons.person_outline,
                title: 'Manage Account',
                onTap: () {},
              ),
              _buildDivider(),
              _buildSettingsItem(
                icon: Icons.notifications_none,
                title: 'Notifications',
                onTap: () {},
              ),
            ]),
            _buildSectionHeader('Legal & Support'),
            _buildSettingsContainer([
              _buildSettingsItem(
                icon: Icons.support_agent,
                title: 'Support & Help',
                onTap: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                        builder: (_) => const SupportHelpScreen()),
                  );
                },
              ),
              _buildDivider(),
              _buildSettingsItem(
                icon: Icons.shield_outlined,
                title: 'Privacy Policy',
                onTap: () {},
              ),
              _buildDivider(),
              _buildSettingsItem(
                icon: Icons.description_outlined,
                title: 'Terms of Service',
                onTap: () {},
              ),
              _buildDivider(),
              _buildSettingsItem(
                icon: Icons.info_outline,
                title: 'About the App',
                onTap: () {},
              ),
            ]),
            const SizedBox(height: 32),
            _buildSettingsContainer([
              _buildSettingsItem(
                title: 'Log Out',
                textColor: Colors.red,
                showChevron: false,
                onTap: () async {
                  await authProvider.logout();
                  if (context.mounted) {
                    Navigator.of(context).pushAndRemoveUntil(
                      MaterialPageRoute(builder: (_) => const LoginScreen()),
                      (route) => false,
                    );
                  }
                },
              ),
            ]),
            const SizedBox(height: 32),
            const Center(
              child: Column(
                children: [
                  Text(
                    'Version 2.1.0 (Build 45)',
                    style: TextStyle(
                        color: Colors.grey,
                        fontSize: 12,
                        fontWeight: FontWeight.w500),
                  ),
                  SizedBox(height: 4),
                  Text(
                    'Nador Real Estate SaaS © 2024',
                    style: TextStyle(color: Colors.grey, fontSize: 10),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 40),
          ],
        ),
      ),
    );
  }

  String _getLanguageName(String code) {
    switch (code) {
      case 'fr':
        return 'Français';
      case 'ar':
        return 'العربية';
      case 'en':
        return 'English';
      default:
        return 'English';
    }
  }

  Widget _buildSectionHeader(String title) {
    return Padding(
      padding: const EdgeInsets.only(left: 16, bottom: 8, top: 24),
      child: Text(
        title.toUpperCase(),
        style: const TextStyle(
          color: Colors.grey,
          fontSize: 12,
          fontWeight: FontWeight.w600,
          letterSpacing: 0.5,
        ),
      ),
    );
  }

  Widget _buildSettingsContainer(List<Widget> children) {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 1,
            spreadRadius: 0,
          ),
        ],
      ),
      child: Column(children: children),
    );
  }

  Widget _buildSettingsItem({
    IconData? icon,
    required String title,
    String? value,
    Color textColor = const Color(0xFF111318),
    bool showChevron = true,
    required VoidCallback onTap,
  }) {
    return ListTile(
      onTap: onTap,
      visualDensity: VisualDensity.compact,
      leading: icon != null
          ? Container(
              padding: const EdgeInsets.all(6),
              decoration: BoxDecoration(
                color: const Color(0xFF135BEC).withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(8),
              ),
              child: Icon(icon, color: const Color(0xFF135BEC), size: 20),
            )
          : null,
      title: Text(
        title,
        style: TextStyle(
          color: textColor,
          fontSize: 16,
          fontWeight: FontWeight.w500,
        ),
        textAlign: icon == null ? TextAlign.center : TextAlign.start,
      ),
      trailing: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          if (value != null)
            Text(
              value,
              style: const TextStyle(color: Colors.grey, fontSize: 15),
            ),
          if (showChevron)
            const Padding(
              padding: EdgeInsets.only(left: 4),
              child: Icon(Icons.chevron_right, color: Colors.grey, size: 20),
            ),
        ],
      ),
    );
  }

  Widget _buildDivider() {
    return const Divider(height: 1, indent: 56, endIndent: 0);
  }
}
