class Semsar {
  final int id;
  final String name;
  final String? email;
  final String? phone;
  final bool isVerified;
  final int listingsCount;
  final double rating;

  Semsar({
    required this.id,
    required this.name,
    this.email,
    this.phone,
    required this.isVerified,
    required this.listingsCount,
    this.rating = 0.0,
  });

  factory Semsar.fromJson(Map<String, dynamic> json) {
    return Semsar(
      id: json['id'],
      name: json['name'],
      email: json['email'],
      phone: json['phone'],
      isVerified: json['is_verified'] == 1 || json['is_verified'] == true,
      listingsCount: json['listings_count'] ?? 0,
      // Pour l'instant rating est injecté par le backend, sinon défaut 0
      rating: json['rating'] != null ? (json['rating'] as num).toDouble() : 0.0,
    );
  }
}
