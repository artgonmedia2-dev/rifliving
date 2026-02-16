import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/favorites_provider.dart';
import '../../core/services/listings_service.dart';
import '../../core/models/listing.dart';
import '../listings/details_screen.dart';
import '../../generated/app_localizations.dart';

class FavoritesScreen extends StatelessWidget {
  const FavoritesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context)!;
    final favoritesProvider = Provider.of<FavoritesProvider>(context);
    final favoriteIds = favoritesProvider.favoriteIds;

    return Scaffold(
      appBar: AppBar(
        title: Text(l10n.saved),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 0,
      ),
      body: favoriteIds.isEmpty
          ? _buildEmptyState(l10n)
          : FutureBuilder<List<Listing>>(
              future: ListingsService.getListings(),
              builder: (context, snapshot) {
                if (snapshot.connectionState == ConnectionState.waiting) {
                  return const Center(child: CircularProgressIndicator());
                }

                if (!snapshot.hasData || snapshot.data!.isEmpty) {
                  return _buildEmptyState(l10n);
                }

                // Filter only favorite listings
                final favoriteListings = snapshot.data!
                    .where((listing) => favoriteIds.contains(listing.id))
                    .toList();

                if (favoriteListings.isEmpty) {
                  return _buildEmptyState(l10n);
                }

                return ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: favoriteListings.length,
                  itemBuilder: (context, index) {
                    final listing = favoriteListings[index];
                    return _buildFavoriteCard(
                        context, listing, favoritesProvider, l10n);
                  },
                );
              },
            ),
    );
  }

  Widget _buildEmptyState(AppLocalizations l10n) {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.favorite_border, size: 80, color: Colors.grey[300]),
          const SizedBox(height: 16),
          Text(
            l10n.noSavedListings,
            style: TextStyle(fontSize: 18, color: Colors.grey[600]),
          ),
          const SizedBox(height: 8),
          Text(
            l10n.startExploring,
            style: TextStyle(fontSize: 14, color: Colors.grey[400]),
          ),
        ],
      ),
    );
  }

  Widget _buildFavoriteCard(BuildContext context, Listing listing,
      FavoritesProvider provider, AppLocalizations l10n) {
    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      clipBehavior: Clip.antiAlias,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(
              builder: (_) => ListingDetailsScreen(listing: listing),
            ),
          );
        },
        child: Row(
          children: [
            // Image
            Container(
              width: 100,
              height: 100,
              color: Colors.grey[300],
              child: listing.photos.isNotEmpty
                  ? Image.network(listing.photos.first, fit: BoxFit.cover)
                  : const Icon(Icons.home, color: Colors.grey),
            ),
            // Info
            Expanded(
              child: Padding(
                padding: const EdgeInsets.all(12),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      listing.title,
                      style: const TextStyle(fontWeight: FontWeight.bold),
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                    ),
                    const SizedBox(height: 4),
                    Text(
                      '${listing.price.toStringAsFixed(0)} MAD',
                      style: const TextStyle(
                        color: Color(0xFF1E88E5),
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      listing.city,
                      style: TextStyle(color: Colors.grey[600], fontSize: 12),
                    ),
                  ],
                ),
              ),
            ),
            // Remove button
            IconButton(
              onPressed: () {
                provider.removeFavorite(listing.id);
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(
                    content: Text('Removed from favorites'),
                    duration: Duration(seconds: 1),
                  ),
                );
              },
              icon: const Icon(Icons.favorite, color: Colors.red),
            ),
          ],
        ),
      ),
    );
  }
}
