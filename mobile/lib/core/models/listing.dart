class Listing {
  final int id;
  final int userId;
  final String title;
  final String? description;
  final String type; // vente, location
  final String category;
  final double price;
  final double? surface;
  final int? rooms;
  final int? bathrooms;
  final String city;
  final String? district;
  final String? address;
  final double? latitude;
  final double? longitude;
  final String status;
  final bool isFeatured;
  final List<String> photos;

  Listing({
    required this.id,
    required this.userId,
    required this.title,
    this.description,
    required this.type,
    required this.category,
    required this.price,
    this.surface,
    this.rooms,
    this.bathrooms,
    required this.city,
    this.district,
    this.address,
    this.latitude,
    this.longitude,
    required this.status,
    required this.isFeatured,
    required this.photos,
  });

  factory Listing.fromJson(Map<String, dynamic> json) {
    // Helper pour parser le prix qui peut être int ou double ou string
    double parseDouble(dynamic value) {
      if (value == null) return 0.0;
      if (value is double) return value;
      if (value is int) return value.toDouble();
      try {
        return double.parse(value.toString());
      } catch (_) {
        return 0.0;
      }
    }

    // Helper pour parser les coordonnées qui peuvent être null
    double? parseOptionalDouble(dynamic value) {
      if (value == null) return null;
      if (value is double) return value;
      if (value is int) return value.toDouble();
      try {
        return double.parse(value.toString());
      } catch (_) {
        return null;
      }
    }

    // Helper pour parser les photos
    List<String> parsePhotos(dynamic value) {
      if (value == null) return [];
      if (value is List) return value.map((e) => e.toString()).toList();
      if (value is String) {
        return [value];
      }
      return [];
    }

    return Listing(
      id: json['id'] is int ? json['id'] : int.parse(json['id'].toString()),
      userId: json['user_id'] != null
          ? (json['user_id'] is int
              ? json['user_id']
              : int.parse(json['user_id'].toString()))
          : (json['ownerId'] is int
              ? json['ownerId']
              : int.tryParse(json['ownerId']?.toString() ?? '0') ?? 0),
      title: json['title'] ?? '',
      description: json['description'],
      type: json['type'] ?? 'vente',
      category: json['category'] ?? 'appartement',
      price: parseDouble(json['price']),
      surface: json['surface'] != null ? parseDouble(json['surface']) : null,
      rooms:
          json['rooms'] != null ? int.tryParse(json['rooms'].toString()) : null,
      bathrooms: json['bathrooms'] != null
          ? int.tryParse(json['bathrooms'].toString())
          : null,
      city: json['city'] ?? '',
      district: json['district'],
      address: json['address'],
      latitude: parseOptionalDouble(json['latitude']),
      longitude: parseOptionalDouble(json['longitude']),
      status: json['status'] ?? 'disponible',
      isFeatured: json['is_featured'] == true || json['is_featured'] == 1,
      photos: parsePhotos(json['photos']),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'user_id': userId,
      'title': title,
      'description': description,
      'type': type,
      'category': category,
      'price': price,
      'surface': surface,
      'rooms': rooms,
      'bathrooms': bathrooms,
      'city': city,
      'district': district,
      'address': address,
      'latitude': latitude,
      'longitude': longitude,
      'status': status,
      'is_featured': isFeatured,
      'photos': photos,
    };
  }
}
