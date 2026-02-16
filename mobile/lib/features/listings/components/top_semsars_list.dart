import 'package:flutter/material.dart';
import '../../../core/api_service.dart';
import '../../../core/models/semsar.dart';

class TopSemsarsList extends StatefulWidget {
  const TopSemsarsList({super.key});

  @override
  State<TopSemsarsList> createState() => _TopSemsarsListState();
}

class _TopSemsarsListState extends State<TopSemsarsList> {
  List<Semsar> _semsars = [];
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchSemsars();
  }

  Future<void> _fetchSemsars() async {
    try {
      final response = await ApiService.get('semsars');
      if (response is List) {
        if (mounted) {
          setState(() {
            _semsars = response.map((json) => Semsar.fromJson(json)).toList();
            _isLoading = false;
          });
        }
      }
    } catch (e) {
      debugPrint('Error fetching semsars: $e');
      if (mounted) setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_semsars.isEmpty && !_isLoading) return const SizedBox.shrink();

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 8.0),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text(
                'Top Verified Semsars',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              if (!_isLoading) ...[
                // Placeholder pour View All
              ]
            ],
          ),
        ),
        SizedBox(
          height: 120,
          child: _isLoading
              ? const Center(child: CircularProgressIndicator())
              : ListView.builder(
                  padding: const EdgeInsets.symmetric(horizontal: 12),
                  scrollDirection: Axis.horizontal,
                  itemCount: _semsars.length,
                  itemBuilder: (context, index) {
                    final semsar = _semsars[index];
                    return _buildSemsarCard(semsar);
                  },
                ),
        ),
      ],
    );
  }

  Widget _buildSemsarCard(Semsar semsar) {
    return Container(
      width: 100,
      margin: const EdgeInsets.symmetric(horizontal: 4.0),
      child: Column(
        children: [
          Stack(
            children: [
              Container(
                width: 70,
                height: 70,
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  border: Border.all(color: Colors.blueAccent, width: 2),
                  image: const DecorationImage(
                    // Placeholder avatar
                    image: NetworkImage(
                        'https://ui-avatars.com/api/?background=random&name=User'),
                    fit: BoxFit.cover,
                  ),
                ),
                // Si on avait une vraie URL d'avatar dans le modèle :
                // child: semsar.avatarUrl != null ? Image.network(...) : ...
              ),
              if (semsar.isVerified)
                Positioned(
                  right: 0,
                  bottom: 0,
                  child: Container(
                    padding: const EdgeInsets.all(2),
                    decoration: const BoxDecoration(
                      color: Colors.blue,
                      shape: BoxShape.circle,
                    ),
                    child:
                        const Icon(Icons.check, size: 12, color: Colors.white),
                  ),
                ),
            ],
          ),
          const SizedBox(height: 8),
          Text(
            semsar.name.split(' ').first, // Juste le prénom pour le style
            style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 12),
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
          ),
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.star, size: 12, color: Colors.amber),
              Text(
                semsar.rating.toStringAsFixed(1),
                style: const TextStyle(fontSize: 10, color: Colors.grey),
              ),
            ],
          ),
        ],
      ),
    );
  }
}
