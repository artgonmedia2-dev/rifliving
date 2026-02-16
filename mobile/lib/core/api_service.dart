import 'package:flutter/foundation.dart';
import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:connectivity_plus/connectivity_plus.dart';
import 'services/secure_storage_service.dart';
import 'config.dart';

class ApiException implements Exception {
  final String message;
  final int statusCode;
  final Map<String, dynamic>? errors;

  ApiException(this.message, this.statusCode, {this.errors});

  @override
  String toString() => message;
}

class ApiService {
  static Future<String?> getToken() async {
    try {
      return await SecureStorageService.getToken();
    } catch (e) {
      debugPrint('Error getting token: $e');
      return null;
    }
  }

  /// Check network connectivity before making requests
  static Future<bool> _hasConnectivity() async {
    try {
      final result = await Connectivity().checkConnectivity();
      return !result.contains(ConnectivityResult.none);
    } catch (_) {
      return true; // Assume connected if check fails
    }
  }

  static Future<Map<String, String>> _headers() async {
    final token = await getToken();
    final headers = Map<String, String>.from(AppConfig.defaultHeaders);

    if (token != null) {
      headers['Authorization'] = 'Bearer $token';
    }

    return headers;
  }

  static Uri _getUri(String endpoint) {
    return Uri.parse('${AppConfig.baseUrl}/$endpoint');
  }

  /// Méthode générique pour effectuer les requêtes et gérer les erreurs
  /// Includes connectivity check and 1 automatic retry for transient failures.
  static Future<dynamic> _request(
    Future<http.Response> Function() requestFn, {
    int retries = 1,
  }) async {
    // Pre-flight connectivity check
    if (!await _hasConnectivity()) {
      throw ApiException(
          'Pas de connexion Internet. Vérifiez votre connexion.', 0);
    }

    try {
      debugPrint('🌐 API Request starting...');
      final response = await requestFn().timeout(
        const Duration(seconds: 30),
        onTimeout: () =>
            throw ApiException('Délai d\'attente dépassé (Timeout)', 408),
      );
      debugPrint('✅ API Response: ${response.statusCode}');
      return _handleResponse(response);
    } on SocketException catch (e) {
      debugPrint('❌ SocketException: $e');
      if (retries > 0) {
        debugPrint('🔄 Retrying request... ($retries retries left)');
        await Future.delayed(const Duration(seconds: 2));
        return _request(requestFn, retries: retries - 1);
      }
      throw ApiException('Serveur inaccessible. Réessayez plus tard.', 0);
    } on HandshakeException catch (e) {
      debugPrint('❌ SSL HandshakeException: $e');
      throw ApiException(
          'Erreur de sécurité de la connexion. Mettez à jour l\'application.',
          0);
    } on TlsException catch (e) {
      debugPrint('❌ TlsException: $e');
      throw ApiException('Erreur de connexion sécurisée: $e', 0);
    } on FormatException {
      throw ApiException('Réponse serveur invalide', 500);
    } catch (e) {
      debugPrint('❌ Unknown error type: ${e.runtimeType} - $e');
      if (e is ApiException) rethrow;
      throw ApiException('Erreur inattendue: $e', 500);
    }
  }

  static Future<dynamic> get(String endpoint) async {
    return _request(() async {
      final headers = await _headers();
      return http.get(_getUri(endpoint), headers: headers);
    });
  }

  static Future<dynamic> post(
      String endpoint, Map<String, dynamic> data) async {
    return _request(() async {
      final headers = await _headers();
      return http.post(
        _getUri(endpoint),
        headers: headers,
        body: jsonEncode(data),
      );
    });
  }

  static Future<dynamic> put(String endpoint, Map<String, dynamic> data) async {
    return _request(() async {
      final headers = await _headers();
      return http.put(
        _getUri(endpoint),
        headers: headers,
        body: jsonEncode(data),
      );
    });
  }

  static Future<dynamic> patch(
      String endpoint, Map<String, dynamic> data) async {
    return _request(() async {
      final headers = await _headers();
      return http.patch(
        _getUri(endpoint),
        headers: headers,
        body: jsonEncode(data),
      );
    });
  }

  static Future<dynamic> postMultipart(
      String endpoint, Map<String, String> fields, List<File> files,
      {String fileKey = 'photos[]'}) async {
    try {
      final headers = await _headers();
      // Remove Content-Type from headers as MultipartRequest sets its own with boundary
      headers.remove('Content-Type');

      final request = http.MultipartRequest('POST', _getUri(endpoint))
        ..headers.addAll(headers)
        ..fields.addAll(fields);

      for (var file in files) {
        request.files.add(await http.MultipartFile.fromPath(
          fileKey,
          file.path,
        ));
      }

      final streamedResponse = await request.send();
      final response = await http.Response.fromStream(streamedResponse);

      return _handleResponse(response);
    } catch (e) {
      if (e is ApiException) rethrow;
      throw ApiException('Erreur lors de l\'envoi multipart: $e', 500);
    }
  }

  static dynamic _handleResponse(http.Response response) {
    final body = response.body;
    dynamic decodedData;

    if (body.isNotEmpty) {
      try {
        decodedData = jsonDecode(body);
      } catch (e) {
        // Not JSON
      }
    }

    // 2xx Status codes
    if (response.statusCode >= 200 && response.statusCode < 300) {
      if (decodedData is Map && decodedData.containsKey('success')) {
        // If it follows the standard { success, data, message } format
        return decodedData['data'];
      }
      return decodedData;
    }

    // Error handling
    String errorMessage = _parseErrorMessage(response.statusCode, decodedData);

    // Extraction des erreurs de validation (422)
    Map<String, dynamic>? validationErrors;
    if (decodedData is Map) {
      if (decodedData.containsKey('errors')) {
        validationErrors = decodedData['errors'];
      } else if (decodedData.containsKey('data') &&
          decodedData['data'] is Map &&
          decodedData['data'].containsKey('errors')) {
        validationErrors = decodedData['data']['errors'];
      }
    }

    throw ApiException(errorMessage, response.statusCode,
        errors: validationErrors);
  }

  static String _parseErrorMessage(int statusCode, dynamic data) {
    if (data is Map) {
      if (data['message'] != null) return data['message'].toString();
      if (data['error'] != null) return data['error'].toString();
      if (data['success'] == false && data['message'] != null) {
        return data['message'].toString();
      }
    }

    switch (statusCode) {
      case 400:
        return 'Requête invalide';
      case 401:
        return 'Session expirée. Veuillez vous reconnecter';
      case 403:
        return 'Accès refusé';
      case 404:
        return 'Ressource introuvable';
      case 422:
        return 'Données invalides : Vérifiez vos informations';
      case 500:
        return 'Erreur serveur interne';
      default:
        return 'Erreur inconnue ($statusCode)';
    }
  }

  /// Convertit les différents formats d'erreurs (Zod, Laravel) en un format plat Map<String, String>
  static Map<String, String> flattenErrors(dynamic errors) {
    final Map<String, String> result = {};
    if (errors == null) return result;

    if (errors is Map) {
      // Format Laravel: {"email": ["Error 1", "Error 2"]}
      errors.forEach((key, value) {
        if (value is List && value.isNotEmpty) {
          result[key] = value.first.toString();
        } else {
          result[key] = value.toString();
        }
      });
    } else if (errors is List) {
      // Format Zod: [{"path": ["email"], "message": "Error"}]
      for (var error in errors) {
        if (error is Map &&
            error.containsKey('path') &&
            error.containsKey('message')) {
          final path = error['path'] as List;
          if (path.isNotEmpty) {
            result[path.first.toString()] = error['message'].toString();
          }
        }
      }
    }
    return result;
  }

  /// Vérifier l'identité (CIN)
  static Future<dynamic> verifyIdentity(String cinNumber, File cinFile) async {
    return postMultipart(
      'profile/verify-identity',
      {'cin_number': cinNumber},
      [cinFile],
      fileKey: 'cin_file',
    );
  }
}
