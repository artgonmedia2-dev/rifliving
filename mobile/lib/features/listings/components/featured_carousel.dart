import 'package:flutter/material.dart';
import '../../../core/models/listing.dart';
import 'listing_card.dart';

class FeaturedCarousel extends StatelessWidget {
  final List<Listing> listings;

  const FeaturedCarousel({super.key, required this.listings});

  @override
  Widget build(BuildContext context) {
    if (listings.isEmpty) return const SizedBox.shrink();

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 8.0),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text(
                'Featured in Nador',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              TextButton(
                onPressed: () {},
                child: const Text('View all'),
              ),
            ],
          ),
        ),
        SizedBox(
          height: 280, // Hauteur ajustée pour les cartes
          child: ListView.builder(
            padding: const EdgeInsets.symmetric(horizontal: 12),
            scrollDirection: Axis.horizontal,
            itemCount: listings.length,
            itemBuilder: (context, index) {
              return SizedBox(
                width: 280,
                child: Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 4.0),
                  child: ListingCard(listing: listings[index]),
                ),
              );
            },
          ),
        ),
      ],
    );
  }
}
