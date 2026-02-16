import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_preferences/shared_preferences.dart';

/// Secure token storage using Android Keystore / iOS Keychain.
/// Replaces plaintext SharedPreferences for sensitive auth tokens.
class SecureStorageService {
  static const _storage = FlutterSecureStorage(
    aOptions: AndroidOptions(encryptedSharedPreferences: true),
    iOptions: IOSOptions(accessibility: KeychainAccessibility.first_unlock),
  );

  static const _tokenKey = 'auth_token';
  static const _refreshTokenKey = 'refresh_token';

  /// Store the auth token securely
  static Future<void> saveToken(String token) async {
    await _storage.write(key: _tokenKey, value: token);
  }

  /// Retrieve the auth token
  static Future<String?> getToken() async {
    try {
      return await _storage.read(key: _tokenKey);
    } catch (e) {
      debugPrint('SecureStorage read error: $e');
      // Fallback to SharedPreferences for migration
      return _migrateFromSharedPreferences();
    }
  }

  /// Store refresh token securely
  static Future<void> saveRefreshToken(String token) async {
    await _storage.write(key: _refreshTokenKey, value: token);
  }

  /// Retrieve refresh token
  static Future<String?> getRefreshToken() async {
    try {
      return await _storage.read(key: _refreshTokenKey);
    } catch (e) {
      debugPrint('SecureStorage refresh token read error: $e');
      return null;
    }
  }

  /// Delete all auth tokens (logout)
  static Future<void> deleteAll() async {
    await _storage.delete(key: _tokenKey);
    await _storage.delete(key: _refreshTokenKey);
    // Also clean up legacy SharedPreferences
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
  }

  /// Migrate existing token from SharedPreferences to secure storage
  /// (one-time migration for existing users)
  static Future<String?> _migrateFromSharedPreferences() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final legacyToken = prefs.getString('auth_token');
      if (legacyToken != null) {
        // Move to secure storage
        await saveToken(legacyToken);
        // Remove from insecure storage
        await prefs.remove('auth_token');
        debugPrint('✅ Migrated auth token to secure storage');
        return legacyToken;
      }
    } catch (e) {
      debugPrint('Migration error: $e');
    }
    return null;
  }
}
