import 'dart:io';
import '../api_service.dart';
import '../models/listing.dart';

class ListingsService {
  /// Récupère la liste des biens
  /// [filters] peut être utilisé pour trier ou filtrer
  static Future<List<Listing>> getListings(
      {Map<String, dynamic>? filters}) async {
    String endpoint = 'listings';
    if (filters != null && filters.isNotEmpty) {
      final queryString = Uri(queryParameters: filters).query;
      endpoint += '?$queryString';
    }

    final response = await ApiService.get(endpoint);
    final data = response;

    List<dynamic> listData = [];

    if (data is Map && data.containsKey('data')) {
      listData = data['data'] as List;
    } else if (data is List) {
      listData = data;
    } else {
      return [];
    }

    return listData.map((json) => Listing.fromJson(json)).toList();
  }

  /// Récupère un bien par son ID
  static Future<Listing> getListing(int id) async {
    final response = await ApiService.get('listings/$id');
    dynamic data = response;

    if (data is Map && data.containsKey('data')) {
      data = data['data'];
    }

    if (data is Map<String, dynamic>) {
      return Listing.fromJson(data);
    }

    throw ApiException('Format de réponse invalide pour le bien #$id', 500);
  }

  /// Crée une nouvelle annonce avec photos
  static Future<Listing> createListing(
      Map<String, String> data, List<File> photos) async {
    final response = await ApiService.postMultipart('listings', data, photos);

    dynamic responseData = response;
    if (responseData is Map && responseData.containsKey('data')) {
      responseData = responseData['data'];
    }

    if (responseData is Map<String, dynamic>) {
      return Listing.fromJson(responseData);
    }

    throw ApiException('Erreur lors de la création de l\'annonce', 500);
  }

  /// Récupère les annonces de l'utilisateur connecté
  static Future<List<Listing>> getMyListings() async {
    final response = await ApiService.get('my-listings');
    final data = response;

    List<dynamic> listData = [];
    if (data is List) {
      listData = data;
    } else if (data is Map && data.containsKey('data')) {
      listData = data['data'] as List;
    }

    return listData.map((json) => Listing.fromJson(json)).toList();
  }
}
