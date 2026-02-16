import 'package:flutter/foundation.dart';
import 'dart:async';
import 'package:laravel_echo/laravel_echo.dart';
import 'package:pusher_client/pusher_client.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart';
import 'notification_service.dart';

class SocketService {
  static Echo? _echo;
  static PusherClient? _pusherClient;
  static int? activeChatUserId;

  static final StreamController<Map<String, dynamic>> _messageStreamController =
      StreamController<Map<String, dynamic>>.broadcast();

  static Stream<Map<String, dynamic>> get messageStream =>
      _messageStreamController.stream;

  static Future<void> init(int currentUserId) async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('auth_token');

    if (token == null) return;

    PusherOptions options = PusherOptions(
      host: AppConfig.wsHost,
      wsPort: AppConfig.wsPort,
      encrypted: AppConfig.wsEncrypted,
      cluster: 'mt1',
      auth: PusherAuth(
        '${AppConfig.baseUrl}/broadcasting/auth',
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ),
    );

    try {
      _pusherClient = PusherClient(
        AppConfig.reverbAppKey,
        options,
        autoConnect: true,
        enableLogging: !AppConfig.isProduction,
      );

      _echo = Echo(
        client: _pusherClient,
        broadcaster: EchoBroadcasterType.Pusher,
      );

      _echo!.private('chat.$currentUserId').listen('MessageSent', (data) {
        if (data != null) {
          final int senderId = data['sender_id'];
          final String messageContent = data['message'] ?? '';

          _messageStreamController.add(Map<String, dynamic>.from(data));

          if (activeChatUserId != senderId) {
            NotificationService.showNotification(
              id: senderId,
              title: 'Nouveau message de l\'agent',
              body: messageContent,
              payload: senderId.toString(),
            );
          }
        }
      }).listen('BookingStatusUpdated', (data) {
        if (data != null && data['booking'] != null) {
          final booking = data['booking'];
          final String status = booking['status'];
          final String listingTitle =
              booking['listing']?['title'] ?? 'une annonce';

          String message = 'Le statut de votre visite a changé';
          if (status == 'confirme') {
            message = 'Votre visite pour "$listingTitle" a été acceptée !';
          } else if (status == 'annule') {
            message = 'Votre visite pour "$listingTitle" a été annulée.';
          }

          NotificationService.showNotification(
            id: booking['id'],
            title: 'Mise à jour de réservation',
            body: message,
          );
        }
      });
    } catch (e) {
      debugPrint('Socket init error: $e');
    }
  }

  static void setActiveChat(int? userId) {
    activeChatUserId = userId;
  }

  static void disconnect() {
    _pusherClient?.disconnect();
    _echo = null;
    _pusherClient = null;
    activeChatUserId = null;
  }
}
