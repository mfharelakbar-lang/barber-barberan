class ApiEndpoints {
  // Use 10.0.2.2 for Android Emulator to connect to localhost on host machine
  // Use 127.0.0.1 or localhost for iOS simulator/desktop
  static const String baseUrl = 'http://localhost:8000/api';

  static const String login = '/login';
  static const String register = '/register';
  static const String logout = '/logout';
  static const String me = '/me';
  
  static const String services = '/services';
  static const String barbers = '/barbers';
  static const String bookings = '/bookings';

  static String barberDetails(int id) => '/barbers/$id';
  static String availableSlots(int id) => '/barbers/$id/available-slots';
  static String bookingDetails(int id) => '/bookings/$id';
}
