import 'package:flutter/material.dart';
import 'api_service.dart';
import 'models/user.dart';
import 'services/socket_service.dart';
import 'services/secure_storage_service.dart';

class AuthProvider with ChangeNotifier {
  bool _isAuthenticated = false;
  String? _token;
  User? _user;

  bool get isAuthenticated => _isAuthenticated;
  User? get user => _user;

  AuthProvider() {
    _loadToken();
  }

  Future<void> _loadToken() async {
    _token = await SecureStorageService.getToken();
    _isAuthenticated = _token != null;
    if (_isAuthenticated) {
      _fetchCurrentUser().then((_) {
        if (_user != null) {
          SocketService.init(_user!.id);
        }
      });
    }
    notifyListeners();
  }

  Future<void> _fetchCurrentUser() async {
    try {
      final response = await ApiService.get('user');
      // ApiService.get retourne response body decoded
      if (response != null) {
        _user = User.fromJson(response);
        notifyListeners();
      }
    } catch (e) {
      debugPrint('Error fetching user: $e');
      // Si erreur 401, le token est peut-être invalide, on pourrait déconnecter
    }
  }

  Future<Map<String, dynamic>> login(String email, String password) async {
    try {
      // Validation basique
      if (email.isEmpty || password.isEmpty) {
        return {
          'success': false,
          'message': 'Veuillez remplir tous les champs'
        };
      }

      if (!email.contains('@')) {
        return {'success': false, 'message': 'Email invalide'};
      }

      if (password.length < 8) {
        return {
          'success': false,
          'message': 'Le mot de passe doit contenir au moins 8 caractères'
        };
      }

      final response = await ApiService.post('auth/login', {
        'email': email.trim(),
        'password': password,
      });

      // ApiService throws ApiException on error, so if we are here, it's success (2xx)
      // The response is already the decoded JSON body (dynamic)

      final data = response as Map<String, dynamic>;
      // Support both standardized 'token' (Node) and legacy 'access_token' (Laravel)
      _token = data['token'] ?? data['access_token'];

      if (_token != null) {
        await SecureStorageService.saveToken(_token!);
        // Save refresh token if present
        if (data.containsKey('refresh_token')) {
          await SecureStorageService.saveRefreshToken(data['refresh_token']);
        }

        _isAuthenticated = true;

        // If the user object is directly in the response (standardized format), use it
        if (data.containsKey('user')) {
          _user = User.fromJson(data['user']);
        } else {
          // Fallback to fetching it
          await _fetchCurrentUser();
        }

        if (_user != null) {
          SocketService.init(_user!.id);
        }
        notifyListeners();
        return {'success': true, 'message': 'Connexion réussie'};
      } else {
        return {
          'success': false,
          'message': 'Réponse invalide du serveur (Token manquant)'
        };
      }
    } on ApiException catch (e) {
      return {
        'success': false,
        'message': e.message,
        'errors':
            ApiService.flattenErrors(e.errors) // Utilisation du helper global
      };
    } catch (e) {
      debugPrint('Login error: $e');
      return {
        'success': false,
        'message': 'Erreur inattendue: ${e.toString()}'
      };
    }
  }

  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
    String? phone,
    String role = 'client',
  }) async {
    try {
      final response = await ApiService.post('auth/register', {
        'name': name,
        'email': email,
        'password': password,
        'phone': phone,
        'role': role,
      });

      final data = response as Map<String, dynamic>;
      _token = data['token'] ?? data['access_token'];

      if (_token != null) {
        await SecureStorageService.saveToken(_token!);
        if (data.containsKey('refresh_token')) {
          await SecureStorageService.saveRefreshToken(data['refresh_token']);
        }
        _isAuthenticated = true;

        if (data.containsKey('user')) {
          _user = User.fromJson(data['user']);
        } else {
          await _fetchCurrentUser();
        }

        if (_user != null) {
          SocketService.init(_user!.id);
        }
        notifyListeners();
        return {'success': true, 'message': 'Inscription réussie'};
      }
      return {'success': false, 'message': 'Erreur lors de l\'inscription'};
    } on ApiException catch (e) {
      return {
        'success': false,
        'message': e.message,
        'errors': ApiService.flattenErrors(e.errors)
      };
    } catch (e) {
      debugPrint('Register error: $e');
      return {
        'success': false,
        'message': 'Erreur inattendue: ${e.toString()}'
      };
    }
  }

  Future<void> logout() async {
    // ... reste du code ...
    try {
      // Appeler l'API de déconnexion si possible
      if (_token != null) {
        try {
          await ApiService.post('auth/logout', {});
        } catch (e) {
          debugPrint('Logout API error (ignored): $e');
        }
      }

      await SecureStorageService.deleteAll();
      _token = null;
      _user = null;
      _isAuthenticated = false;
      SocketService.disconnect();
      notifyListeners();
    } catch (e) {
      debugPrint('Logout error: $e');
      // Force logout even on error
      await SecureStorageService.deleteAll();
      _token = null;
      _user = null;
      _isAuthenticated = false;
      notifyListeners();
    }
  }
}
