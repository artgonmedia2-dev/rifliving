import 'package:flutter_test/flutter_test.dart';
import 'package:rifliving_mobile/core/api_service.dart';

void main() {
  group('ApiService.flattenErrors', () {
    test('should flatten Laravel error format', () {
      final errors = {
        'email': ['The email has already been taken.'],
        'password': ['The password must be at least 8 characters.']
      };

      final flattened = ApiService.flattenErrors(errors);

      expect(flattened['email'], 'The email has already been taken.');
      expect(
          flattened['password'], 'The password must be at least 8 characters.');
    });

    test('should flatten Node.js (Zod) error format', () {
      final errors = [
        {
          'path': ['email'],
          'message': 'Invalid email address'
        },
        {
          'path': ['password'],
          'message': 'String must contain at least 8 character(s)'
        }
      ];

      final flattened = ApiService.flattenErrors(errors);

      expect(flattened['email'], 'Invalid email address');
      expect(
          flattened['password'], 'String must contain at least 8 character(s)');
    });

    test('should handle null or empty errors', () {
      expect(ApiService.flattenErrors(null), isEmpty);
      expect(ApiService.flattenErrors({}), isEmpty);
      expect(ApiService.flattenErrors([]), isEmpty);
    });

    test('should handle simple Map errors', () {
      final errors = {'field': 'Simple error message'};
      final flattened = ApiService.flattenErrors(errors);
      expect(flattened['field'], 'Simple error message');
    });
  });
}
