class BarberModel {
  final int id;
  final int userId;
  final String name;
  final String email;
  final String? photo;
  final String speciality;
  final int experience;
  final double rating;
  final String status;

  BarberModel({
    required this.id,
    required this.userId,
    required this.name,
    required this.email,
    this.photo,
    required this.speciality,
    required this.experience,
    required this.rating,
    required this.status,
  });

  factory BarberModel.fromJson(Map<String, dynamic> json) {
    return BarberModel(
      id: json['id'] as int,
      userId: json['user_id'] as int,
      name: json['name'] as String,
      email: json['email'] as String,
      photo: json['photo'] as String?,
      speciality: json['speciality'] as String,
      experience: json['experience'] as int,
      rating: (json['rating'] is int)
          ? (json['rating'] as int).toDouble()
          : double.parse(json['rating'].toString()),
      status: json['status'] as String,
    );
  }
}
