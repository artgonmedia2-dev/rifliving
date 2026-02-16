class AppConfig {
  /// Toggle for production vs development
  static const bool isProduction = true;

  /// L'URL de base pour l'API Laravel
  /// Production : https://restaurantrif.com/api
  /// Dev local  : http://192.168.0.104:8000/api
  static String get baseUrl {
    if (isProduction) {
      return 'https://restaurantrif.com/api';
    }
    return 'http://192.168.0.104:8000/api';
  }

  /// WebSocket configuration
  static String get wsHost {
    if (isProduction) {
      return 'restaurantrif.com';
    }
    return '10.0.2.2'; // Android emulator → host machine
  }

  static int get wsPort => isProduction ? 443 : 8080;
  static bool get wsEncrypted => isProduction;

  /// Reverb/Pusher App Key (loaded from env in production)
  static const String reverbAppKey = 'riflivingkey123';

  /// Headers par défaut incluant le Content-Type
  static const Map<String, String> defaultHeaders = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  };
}
