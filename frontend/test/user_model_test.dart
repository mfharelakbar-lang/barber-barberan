import 'package:flutter_test/flutter_test.dart';
import 'package:mobile/features/auth/data/models/user_model.dart';

void main() {
  group('UserModel Unit Tests', () {
    test('Should parse customer user correctly from JSON', () {
      final json = {
        'id': 1,
        'name': 'John Doe',
        'email': 'john@example.com',
        'role': 'customer'
      };

      final user = UserModel.fromJson(json);

      expect(user.id, 1);
      expect(user.name, 'John Doe');
      expect(user.email, 'john@example.com');
      expect(user.role, 'customer');
      expect(user.isCustomer, isTrue);
      expect(user.isAdmin, isFalse);
      expect(user.isBarber, isFalse);
    });

    test('Should parse admin user correctly from JSON', () {
      final json = {
        'id': 2,
        'name': 'Admin User',
        'email': 'admin@example.com',
        'role': 'admin'
      };

      final user = UserModel.fromJson(json);

      expect(user.isAdmin, isTrue);
      expect(user.isCustomer, isFalse);
    });

    test('Should serialize UserModel to JSON correctly', () {
      final user = UserModel(
        id: 3,
        name: 'Barber User',
        email: 'barber@example.com',
        role: 'barber',
      );

      final json = user.toJson();

      expect(json['id'], 3);
      expect(json['name'], 'Barber User');
      expect(json['email'], 'barber@example.com');
      expect(json['role'], 'barber');
    });
  });
}
