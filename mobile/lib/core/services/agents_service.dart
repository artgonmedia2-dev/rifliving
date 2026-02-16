import '../api_service.dart';
import '../models/user.dart';
import '../models/listing.dart';

class AgentsService {
  static Future<Map<String, dynamic>> getAgentProfile(int id) async {
    final response = await ApiService.get('agents/$id');

    return {
      'agent': User.fromJson(response['agent']),
      'listings': (response['listings'] as List)
          .map((l) => Listing.fromJson(l))
          .toList(),
    };
  }
}
