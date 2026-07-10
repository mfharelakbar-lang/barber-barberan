class BookingModel {
  final int id;
  final String bookingCode;
  final int customerId;
  final String customerName;
  final int barberId;
  final String barberName;
  final String barberSpeciality;
  final int serviceId;
  final String serviceName;
  final int serviceDuration;
  final double servicePrice;
  final String bookingDate;
  final String bookingTime;
  final String endTime;
  final String status;
  final String? notes;
  final String createdAt;

  BookingModel({
    required this.id,
    required this.bookingCode,
    required this.customerId,
    required this.customerName,
    required this.barberId,
    required this.barberName,
    required this.barberSpeciality,
    required this.serviceId,
    required this.serviceName,
    required this.serviceDuration,
    required this.servicePrice,
    required this.bookingDate,
    required this.bookingTime,
    required this.endTime,
    required this.status,
    this.notes,
    required this.createdAt,
  });

  factory BookingModel.fromJson(Map<String, dynamic> json) {
    return BookingModel(
      id: json['id'] as int,
      bookingCode: json['booking_code'] as String,
      customerId: json['customer_id'] as int,
      customerName: json['customer_name'] as String,
      barberId: json['barber_id'] as int,
      barberName: json['barber_name'] as String,
      barberSpeciality: json['barber_speciality'] ?? '',
      serviceId: json['service_id'] as int,
      serviceName: json['service_name'] as String,
      serviceDuration: json['service_duration'] as int,
      servicePrice: (json['service_price'] is int)
          ? (json['service_price'] as int).toDouble()
          : double.parse(json['service_price'].toString()),
      bookingDate: json['booking_date'] as String,
      bookingTime: json['booking_time'] as String,
      endTime: json['end_time'] as String,
      status: json['status'] as String,
      notes: json['notes'] as String?,
      createdAt: json['created_at'] as String,
    );
  }
}
