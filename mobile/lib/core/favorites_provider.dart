import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';

class FavoritesProvider extends ChangeNotifier {
  static const String _favoritesKey = 'favorite_listings';

  Set<int> _favoriteIds = {};

  Set<int> get favoriteIds => _favoriteIds;

  FavoritesProvider() {
    _loadFavorites();
  }

  Future<void> _loadFavorites() async {
    final prefs = await SharedPreferences.getInstance();
    final List<String>? savedIds = prefs.getStringList(_favoritesKey);
    if (savedIds != null) {
      _favoriteIds = savedIds.map((id) => int.parse(id)).toSet();
      notifyListeners();
    }
  }

  Future<void> _saveFavorites() async {
    final prefs = await SharedPreferences.getInstance();
    final List<String> stringIds =
        _favoriteIds.map((id) => id.toString()).toList();
    await prefs.setStringList(_favoritesKey, stringIds);
  }

  bool isFavorite(int listingId) {
    return _favoriteIds.contains(listingId);
  }

  Future<void> toggleFavorite(int listingId) async {
    if (_favoriteIds.contains(listingId)) {
      _favoriteIds.remove(listingId);
    } else {
      _favoriteIds.add(listingId);
    }
    await _saveFavorites();
    notifyListeners();
  }

  Future<void> addFavorite(int listingId) async {
    if (!_favoriteIds.contains(listingId)) {
      _favoriteIds.add(listingId);
      await _saveFavorites();
      notifyListeners();
    }
  }

  Future<void> removeFavorite(int listingId) async {
    if (_favoriteIds.contains(listingId)) {
      _favoriteIds.remove(listingId);
      await _saveFavorites();
      notifyListeners();
    }
  }

  int get favoriteCount => _favoriteIds.length;
}
