import 'dart:convert';
import 'package:http/http.dart' as http;
import '../config.dart';
import '../models/message.dart';
import 'package:shared_preferences/shared_preferences.dart';

class ChatService {
  static Future<String?> _getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('auth_token');
  }

  static Future<List<Conversation>> getConversations() async {
    final token = await _getToken();
    if (token == null) return [];

    final response = await http.get(
      Uri.parse('${AppConfig.baseUrl}/chat/conversations'),
      headers: {
        'Authorization': 'Bearer $token',
        'Accept': 'application/json',
      },
    );

    if (response.statusCode == 200) {
      final List<dynamic> data = json.decode(response.body);
      return data.map((json) => Conversation.fromJson(json)).toList();
    }
    return [];
  }

  static Future<List<Message>> getMessages(int receiverId) async {
    final token = await _getToken();
    if (token == null) return [];

    final response = await http.get(
      Uri.parse('${AppConfig.baseUrl}/chat/messages/$receiverId'),
      headers: {
        'Authorization': 'Bearer $token',
        'Accept': 'application/json',
      },
    );

    if (response.statusCode == 200) {
      final List<dynamic> data = json.decode(response.body);
      return data.map((json) => Message.fromJson(json)).toList();
    }
    return [];
  }

  static Future<Message?> sendMessage(int receiverId, String content,
      {int? listingId}) async {
    final token = await _getToken();
    if (token == null) return null;

    final response = await http.post(
      Uri.parse('${AppConfig.baseUrl}/chat/messages/$receiverId'),
      headers: {
        'Authorization': 'Bearer $token',
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: json.encode({
        'message': content,
        'listing_id': listingId,
      }),
    );

    if (response.statusCode == 200) {
      return Message.fromJson(json.decode(response.body));
    }
    return null;
  }

  static Future<int> getUnreadCount() async {
    final token = await _getToken();
    if (token == null) return 0;

    final response = await http.get(
      Uri.parse('${AppConfig.baseUrl}/chat/unread-count'),
      headers: {
        'Authorization': 'Bearer $token',
        'Accept': 'application/json',
      },
    );

    if (response.statusCode == 200) {
      final data = json.decode(response.body);
      return data['count'] ?? 0;
    }
    return 0;
  }

  static Future<void> markAsRead(int messageId) async {
    final token = await _getToken();
    if (token == null) return;

    await http.post(
      Uri.parse('${AppConfig.baseUrl}/chat/read/$messageId'),
      headers: {
        'Authorization': 'Bearer $token',
        'Accept': 'application/json',
      },
    );
  }
}
