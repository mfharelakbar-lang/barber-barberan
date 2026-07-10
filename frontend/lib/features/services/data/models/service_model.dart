class ServiceModel {
  final int id;
  final String name;
  final int duration;
  final double price;
  final String? description;

  ServiceModel({
    required this.id,
    required this.name,
    required this.duration,
    required this.price,
    this.description,
  });

  factory ServiceModel.fromJson(Map<String, dynamic> json) {
    return ServiceModel(
      id: json['id'] as int,
      name: json['name'] as String,
      duration: json['duration'] as int,
      price: (json['price'] is int)
          ? (json['price'] as int).toDouble()
          : double.parse(json['price'].toString()),
      description: json['description'] as String?,
    );
  }
}
