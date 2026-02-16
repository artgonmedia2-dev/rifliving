class User {
  final int id;
  final String name;
  final String email;
  final String? phone;
  final String? role;
  final bool isVerified;
  final String? createdAt;

  User({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    this.role,
    this.isVerified = false,
    this.createdAt,
  });

  /// Factory pour créer un User depuis un JSON
  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'] is int ? json['id'] : int.parse(json['id'].toString()),
      name: json['name'] ?? '',
      email: json['email'] ?? '',
      phone: json['phone'],
      role: json['role'] ?? 'client',
      isVerified: json['is_verified'] == 1 || json['is_verified'] == true,
      createdAt: json['created_at'],
    );
  }

  /// Convertit un User en Map JSON
  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'phone': phone,
      'role': role,
      'is_verified': isVerified,
      'created_at': createdAt,
    };
  }
}
