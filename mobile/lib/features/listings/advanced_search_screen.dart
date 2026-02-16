import 'package:flutter/material.dart';
import '../../core/models/listing.dart';
import '../../core/services/listings_service.dart';
import 'components/listing_card.dart';

class AdvancedSearchScreen extends StatefulWidget {
  const AdvancedSearchScreen({super.key});

  @override
  State<AdvancedSearchScreen> createState() => _AdvancedSearchScreenState();
}

class _AdvancedSearchScreenState extends State<AdvancedSearchScreen> {
  // Controllers
  final _keywordController = TextEditingController();
  final _minPriceController = TextEditingController();
  final _maxPriceController = TextEditingController();
  final _minSurfaceController = TextEditingController();

  // State
  String? _selectedCity;
  String _selectedType = 'vente'; // ou 'location'
  String? _selectedCategory;
  int _minRooms = 0;

  bool _isLoading = false;
  List<Listing>? _searchResults;
  bool _hasSearched = false;

  final List<String> _cities = [
    'Nador',
    'Al Hoceima',
    'Driouch',
    'Selouane',
    'Zaio'
  ];
  final List<String> _categories = [
    'Appartement',
    'Maison',
    'Terrain',
    'Local Commercial',
    'Villa'
  ];

  Future<void> _performSearch() async {
    setState(() {
      _isLoading = true;
      _searchResults = null;
    });

    try {
      final filters = <String, dynamic>{
        'type': _selectedType,
      };

      if (_keywordController.text.isNotEmpty) {
        filters['search'] = _keywordController.text;
      }
      if (_selectedCity != null) {
        filters['city'] = _selectedCity;
      }
      if (_selectedCategory != null) {
        filters['category'] =
            _selectedCategory!.toLowerCase().replaceAll(' ', '_');
      }
      if (_minPriceController.text.isNotEmpty) {
        filters['min_price'] = _minPriceController.text;
      }
      if (_maxPriceController.text.isNotEmpty) {
        filters['max_price'] = _maxPriceController.text;
      }
      if (_minSurfaceController.text.isNotEmpty) {
        filters['min_surface'] = _minSurfaceController.text;
      }
      if (_minRooms > 0) {
        filters['min_rooms'] = _minRooms.toString();
      }

      final results = await ListingsService.getListings(filters: filters);

      if (mounted) {
        setState(() {
          _searchResults = results;
          _hasSearched = true;
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Erreur de recherche: $e')),
        );
        setState(() => _isLoading = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Recherche Avancée'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 0,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // --- FILTRES ---
            _buildSectionTitle('Mots-clés'),
            TextField(
              controller: _keywordController,
              decoration: const InputDecoration(
                hintText: 'Ex: Appartement vue mer...',
                prefixIcon: Icon(Icons.search),
                border: OutlineInputBorder(),
              ),
            ),
            const SizedBox(height: 16),

            _buildSectionTitle('Type de Transaction'),
            Row(
              children: [
                _buildTypeChip('Vente', 'vente'),
                const SizedBox(width: 12),
                _buildTypeChip('Location', 'location'),
              ],
            ),
            const SizedBox(height: 16),

            Row(
              children: [
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _buildSectionTitle('Vislle'),
                      DropdownButtonFormField<String>(
                        initialValue: _selectedCity,
                        items: _cities
                            .map((c) =>
                                DropdownMenuItem(value: c, child: Text(c)))
                            .toList(),
                        onChanged: (v) => setState(() => _selectedCity = v),
                        decoration:
                            const InputDecoration(border: OutlineInputBorder()),
                        hint: const Text('Toutes'),
                      ),
                    ],
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _buildSectionTitle('Catégorie'),
                      DropdownButtonFormField<String>(
                        initialValue: _selectedCategory,
                        items: _categories
                            .map((c) =>
                                DropdownMenuItem(value: c, child: Text(c)))
                            .toList(),
                        onChanged: (v) => setState(() => _selectedCategory = v),
                        decoration:
                            const InputDecoration(border: OutlineInputBorder()),
                        hint: const Text('Toutes'),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),

            _buildSectionTitle('Budget (MAD)'),
            Row(
              children: [
                Expanded(
                  child: TextField(
                    controller: _minPriceController,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(
                      labelText: 'Min',
                      border: OutlineInputBorder(),
                    ),
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: TextField(
                    controller: _maxPriceController,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(
                      labelText: 'Max',
                      border: OutlineInputBorder(),
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),

            Row(
              children: [
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _buildSectionTitle('Surface Min (m²)'),
                      TextField(
                        controller: _minSurfaceController,
                        keyboardType: TextInputType.number,
                        decoration: const InputDecoration(
                          border: OutlineInputBorder(),
                          hintText: 'Ex: 80',
                        ),
                      ),
                    ],
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _buildSectionTitle('Chambres Min'),
                      Container(
                        decoration: BoxDecoration(
                          border: Border.all(color: Colors.grey),
                          borderRadius: BorderRadius.circular(4),
                        ),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            IconButton(
                              onPressed: () => setState(() => _minRooms =
                                  _minRooms > 0 ? _minRooms - 1 : 0),
                              icon: const Icon(Icons.remove),
                            ),
                            Text('$_minRooms',
                                style: const TextStyle(
                                    fontSize: 16, fontWeight: FontWeight.bold)),
                            IconButton(
                              onPressed: () => setState(() => _minRooms++),
                              icon: const Icon(Icons.add),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 24),

            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: _performSearch,
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.black,
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 16),
                ),
                child: _isLoading
                    ? const SizedBox(
                        width: 24,
                        height: 24,
                        child: CircularProgressIndicator(color: Colors.white))
                    : const Text('RECHERCHER',
                        style: TextStyle(
                            fontSize: 16, fontWeight: FontWeight.bold)),
              ),
            ),
            const Divider(height: 48),

            // --- RÉSULTATS ---
            if (_hasSearched) ...[
              Text(
                '${_searchResults?.length ?? 0} Résultat(s)',
                style:
                    const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              if (_searchResults != null && _searchResults!.isNotEmpty)
                ListView.builder(
                  shrinkWrap: true,
                  physics: const NeverScrollableScrollPhysics(),
                  itemCount: _searchResults!.length,
                  itemBuilder: (context, index) {
                    return Padding(
                      padding: const EdgeInsets.only(bottom: 16),
                      child: ListingCard(listing: _searchResults![index]),
                    );
                  },
                )
              else
                const Center(
                  child: Padding(
                    padding: EdgeInsets.all(32.0),
                    child: Text('Aucun bien ne correspond à vos critères.'),
                  ),
                ),
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildSectionTitle(String title) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8.0),
      child: Text(title,
          style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14)),
    );
  }

  Widget _buildTypeChip(String label, String value) {
    final isSelected = _selectedType == value;
    return ChoiceChip(
      label: Text(label),
      selected: isSelected,
      onSelected: (selected) {
        if (selected) setState(() => _selectedType = value);
      },
      selectedColor: Colors.black,
      labelStyle: TextStyle(color: isSelected ? Colors.white : Colors.black),
    );
  }
}
