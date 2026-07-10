import 'package:flutter_secure_storage/flutter_secure_storage.dart';

class SecureStorageService {
  final FlutterSecureStorage _storage = const FlutterSecureStorage();

  static const String _tokenKey = 'auth_token';
  static const String _userKey = 'user_data';

  /// Save the authentication token
  Future<void> saveToken(String token) async {
    await _storage.write(key: _tokenKey, value: token);
  }

  /// Retrieve the saved authentication token
  Future<String?> getToken() async {
    return await _storage.read(key: _tokenKey);
  }

  /// Delete the saved token
  Future<void> deleteToken() async {
    await _storage.delete(key: _tokenKey);
  }

  /// Save raw JSON user data
  Future<void> saveUserData(String userDataJson) async {
    await _storage.write(key: _userKey, value: userDataJson);
  }

  /// Get saved user data
  Future<String?> getUserData() async {
    return await _storage.read(key: _userKey);
  }

  /// Delete saved user data
  Future<void> deleteUserData() async {
    await _storage.delete(key: _userKey);
  }

  /// Clear all stored credentials (logout helper)
  Future<void> clearAuth() async {
    await deleteToken();
    await deleteUserData();
  }
}
