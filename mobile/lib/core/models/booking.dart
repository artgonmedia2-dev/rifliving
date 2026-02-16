import 'listing.dart';
import 'user.dart';

class Booking {
  final int id;
  final int listingId;
  final int clientId;
  final DateTime requestedDate;
  final String status; // 'en_attente', 'confirme', 'refuse', 'annule'
  final String? message;
  final Listing? listing;
  final User? client;
  final DateTime createdAt;

  Booking({
    required this.id,
    required this.listingId,
    required this.clientId,
    required this.requestedDate,
    required this.status,
    this.message,
    this.listing,
    this.client,
    required this.createdAt,
  });

  factory Booking.fromJson(Map<String, dynamic> json) {
    return Booking(
      id: json['id'],
      listingId: int.parse(json['listing_id'].toString()),
      clientId: int.parse(json['client_id'].toString()),
      requestedDate: DateTime.parse(json['requested_date']),
      status: json['status'] ?? 'en_attente',
      message: json['message'],
      listing:
          json['listing'] != null ? Listing.fromJson(json['listing']) : null,
      client: json['client'] != null ? User.fromJson(json['client']) : null,
      createdAt: DateTime.parse(json['created_at']),
    );
  }
}
