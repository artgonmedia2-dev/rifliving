import '../api_service.dart';
import '../models/booking.dart';

class BookingsService {
  /// Créer une demande de réservation (visite)
  static Future<Booking> createBooking({
    required int listingId,
    required DateTime date,
    String? message,
  }) async {
    final response = await ApiService.post('bookings', {
      'listing_id': listingId,
      'requested_date': date.toIso8601String(),
      'message': message,
    });

    return Booking.fromJson(response);
  }

  /// Récupérer les réservations de l'utilisateur
  static Future<List<Booking>> getMyBookings() async {
    final response = await ApiService.get('my-bookings');

    if (response is List) {
      return response.map((json) => Booking.fromJson(json)).toList();
    }
    return [];
  }

  /// Mettre à jour le statut d'une réservation (pour l'agent)
  static Future<Booking> updateBookingStatus(int id, String status) async {
    final response = await ApiService.patch('bookings/$id/status', {
      'status': status,
    });
    return Booking.fromJson(response);
  }
}
