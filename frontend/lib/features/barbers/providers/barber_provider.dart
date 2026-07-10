import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/providers/global_providers.dart';
import '../data/models/barber_model.dart';

/// Fetches list of active barbers
final barbersProvider = FutureProvider<List<BarberModel>>((ref) async {
  final repository = ref.watch(barberRepositoryProvider);
  return await repository.getBarbers();
});

/// Fetches details of a specific barber by id
final barberDetailsProvider = FutureProvider.family<BarberModel, int>((ref, id) async {
  final repository = ref.watch(barberRepositoryProvider);
  return await repository.getBarberDetails(id);
});
