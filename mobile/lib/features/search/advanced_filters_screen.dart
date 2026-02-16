import 'package:flutter/material.dart';

class AdvancedFiltersScreen extends StatefulWidget {
  const AdvancedFiltersScreen({super.key});

  @override
  State<AdvancedFiltersScreen> createState() => _AdvancedFiltersScreenState();
}

class _AdvancedFiltersScreenState extends State<AdvancedFiltersScreen> {
  // Property Type
  String _selectedType = 'apartment';

  // Location (selected neighborhoods)
  final List<String> _selectedLocations = ['Nador Ville'];
  final List<String> _availableLocations = [
    'Nador Ville',
    'Hay Al Matar',
    'Corniche',
    'Ouled Mimoun',
    'Selouane',
    'Beni Ansar',
    'Hay El Fadila',
    'Marchica'
  ];

  // Price Range
  RangeValues _priceRange = const RangeValues(200000, 2000000);

  // Bedrooms
  int? _selectedBedrooms;

  // Surface Area
  final TextEditingController _minSurfaceController = TextEditingController();
  final TextEditingController _maxSurfaceController = TextEditingController();

  // Save Alert
  bool _saveAlert = false;

  @override
  void dispose() {
    _minSurfaceController.dispose();
    _maxSurfaceController.dispose();
    super.dispose();
  }

  void _resetFilters() {
    setState(() {
      _selectedType = 'apartment';
      _selectedLocations.clear();
      _priceRange = const RangeValues(200000, 2000000);
      _selectedBedrooms = null;
      _minSurfaceController.clear();
      _maxSurfaceController.clear();
      _saveAlert = false;
    });
  }

  void _applyFilters() {
    // Return filter data to previous screen
    Navigator.pop(context, {
      'type': _selectedType,
      'locations': _selectedLocations,
      'minPrice': _priceRange.start.toInt(),
      'maxPrice': _priceRange.end.toInt(),
      'bedrooms': _selectedBedrooms,
      'minSurface': int.tryParse(_minSurfaceController.text),
      'maxSurface': int.tryParse(_maxSurfaceController.text),
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.grey[50],
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.close, color: Colors.black),
          onPressed: () => Navigator.pop(context),
        ),
        title: const Text(
          'Filters',
          style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold),
        ),
        centerTitle: true,
        actions: [
          TextButton(
            onPressed: _resetFilters,
            child: Text(
              'Reset',
              style: TextStyle(
                  color: Colors.grey[600], fontWeight: FontWeight.bold),
            ),
          ),
        ],
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.only(bottom: 100),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Property Type Section
            _buildSection(
              title: 'Property Type',
              child: _buildPropertyTypeGrid(),
            ),

            _buildDivider(),

            // Location Section
            _buildSection(
              title: 'Location',
              child: _buildLocationSection(),
            ),

            _buildDivider(),

            // Price Range Section
            _buildSection(
              title: 'Price Range (MAD)',
              child: _buildPriceRangeSection(),
            ),

            _buildDivider(),

            // Surface Area Section
            _buildSection(
              title: 'Surface Area (m²)',
              child: _buildSurfaceAreaSection(),
            ),

            _buildDivider(),

            // Bedrooms Section
            _buildSection(
              title: 'Bedrooms',
              child: _buildBedroomsSection(),
            ),

            _buildDivider(),

            // Save Alert Section
            _buildAlertSection(),
          ],
        ),
      ),
      bottomSheet: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.white,
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.05),
              blurRadius: 10,
              offset: const Offset(0, -2),
            ),
          ],
        ),
        child: SafeArea(
          child: SizedBox(
            width: double.infinity,
            child: ElevatedButton.icon(
              onPressed: _applyFilters,
              icon: const Icon(Icons.search, color: Colors.white),
              label: const Text(
                'Show Results',
                style: TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: Colors.white),
              ),
              style: ElevatedButton.styleFrom(
                backgroundColor: const Color(0xFF1E88E5),
                padding: const EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildSection({required String title, required Widget child}) {
    return Padding(
      padding: const EdgeInsets.all(16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            title,
            style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
          ),
          const SizedBox(height: 12),
          child,
        ],
      ),
    );
  }

  Widget _buildDivider() {
    return Container(
      height: 1,
      color: Colors.grey[200],
      margin: const EdgeInsets.symmetric(horizontal: 16),
    );
  }

  Widget _buildPropertyTypeGrid() {
    final types = [
      {'id': 'apartment', 'icon': Icons.apartment, 'label': 'Apartment'},
      {'id': 'villa', 'icon': Icons.villa, 'label': 'Villa'},
      {'id': 'land', 'icon': Icons.landscape, 'label': 'Land'},
      {'id': 'office', 'icon': Icons.business, 'label': 'Office'},
    ];

    return GridView.builder(
      shrinkWrap: true,
      physics: const NeverScrollableScrollPhysics(),
      gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
        crossAxisCount: 2,
        mainAxisSpacing: 12,
        crossAxisSpacing: 12,
        childAspectRatio: 2.5,
      ),
      itemCount: types.length,
      itemBuilder: (context, index) {
        final type = types[index];
        final isSelected = _selectedType == type['id'];

        return GestureDetector(
          onTap: () => setState(() => _selectedType = type['id'] as String),
          child: Container(
            decoration: BoxDecoration(
              color: isSelected
                  ? const Color(0xFF1E88E5).withValues(alpha: 0.1)
                  : Colors.white,
              borderRadius: BorderRadius.circular(12),
              border: Border.all(
                color: isSelected ? const Color(0xFF1E88E5) : Colors.grey[300]!,
                width: isSelected ? 2 : 1,
              ),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Icon(
                  type['icon'] as IconData,
                  color:
                      isSelected ? const Color(0xFF1E88E5) : Colors.grey[600],
                  size: 20,
                ),
                const SizedBox(width: 8),
                Text(
                  type['label'] as String,
                  style: TextStyle(
                    color:
                        isSelected ? const Color(0xFF1E88E5) : Colors.grey[600],
                    fontWeight: isSelected ? FontWeight.bold : FontWeight.w500,
                  ),
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  Widget _buildLocationSection() {
    return Column(
      children: [
        // Search Input
        TextField(
          decoration: InputDecoration(
            hintText: 'Search Neighborhoods in Nador',
            prefixIcon: const Icon(Icons.search, color: Colors.grey),
            filled: true,
            fillColor: Colors.grey[100],
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: BorderSide.none,
            ),
          ),
        ),
        const SizedBox(height: 12),
        // Selected Chips
        Wrap(
          spacing: 8,
          runSpacing: 8,
          children: _selectedLocations.map((location) {
            return Chip(
              label: Text(location,
                  style: const TextStyle(
                      color: Color(0xFF1E88E5), fontWeight: FontWeight.bold)),
              backgroundColor: const Color(0xFF1E88E5).withValues(alpha: 0.1),
              deleteIcon:
                  const Icon(Icons.close, size: 18, color: Color(0xFF1E88E5)),
              onDeleted: () =>
                  setState(() => _selectedLocations.remove(location)),
            );
          }).toList(),
        ),
        const SizedBox(height: 12),
        // Available Locations
        Wrap(
          spacing: 8,
          runSpacing: 8,
          children: _availableLocations
              .where((loc) => !_selectedLocations.contains(loc))
              .map((location) {
            return ActionChip(
              label: Text(location),
              onPressed: () => setState(() => _selectedLocations.add(location)),
              backgroundColor: Colors.white,
              side: BorderSide(color: Colors.grey[300]!),
            );
          }).toList(),
        ),
      ],
    );
  }

  Widget _buildPriceRangeSection() {
    return Column(
      children: [
        RangeSlider(
          values: _priceRange,
          min: 0,
          max: 5000000,
          divisions: 50,
          activeColor: const Color(0xFF1E88E5),
          inactiveColor: Colors.grey[300],
          onChanged: (values) => setState(() => _priceRange = values),
        ),
        const SizedBox(height: 8),
        Row(
          children: [
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Min Price',
                      style: TextStyle(fontSize: 12, color: Colors.grey[600])),
                  const SizedBox(height: 4),
                  Container(
                    padding: const EdgeInsets.symmetric(
                        horizontal: 12, vertical: 10),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(color: Colors.grey[300]!),
                    ),
                    child: Text(
                      '${_priceRange.start.toInt().toString().replaceAllMapped(RegExp(r'(\d{1,3})(?=(\d{3})+(?!\d))'), (m) => '${m[1]},')} MAD',
                      style: const TextStyle(fontWeight: FontWeight.bold),
                    ),
                  ),
                ],
              ),
            ),
            const Padding(
              padding: EdgeInsets.symmetric(horizontal: 16),
              child: Text('-', style: TextStyle(color: Colors.grey)),
            ),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Max Price',
                      style: TextStyle(fontSize: 12, color: Colors.grey[600])),
                  const SizedBox(height: 4),
                  Container(
                    padding: const EdgeInsets.symmetric(
                        horizontal: 12, vertical: 10),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(color: Colors.grey[300]!),
                    ),
                    child: Text(
                      '${_priceRange.end.toInt().toString().replaceAllMapped(RegExp(r'(\d{1,3})(?=(\d{3})+(?!\d))'), (m) => '${m[1]},')} MAD',
                      style: const TextStyle(fontWeight: FontWeight.bold),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ],
    );
  }

  Widget _buildSurfaceAreaSection() {
    return Row(
      children: [
        Expanded(
          child: TextField(
            controller: _minSurfaceController,
            keyboardType: TextInputType.number,
            decoration: InputDecoration(
              hintText: 'Min',
              suffixText: 'm²',
              filled: true,
              fillColor: Colors.white,
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(8),
                borderSide: BorderSide(color: Colors.grey[300]!),
              ),
            ),
          ),
        ),
        const Padding(
          padding: EdgeInsets.symmetric(horizontal: 16),
          child: Text('-', style: TextStyle(color: Colors.grey)),
        ),
        Expanded(
          child: TextField(
            controller: _maxSurfaceController,
            keyboardType: TextInputType.number,
            decoration: InputDecoration(
              hintText: 'Max',
              suffixText: 'm²',
              filled: true,
              fillColor: Colors.white,
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(8),
                borderSide: BorderSide(color: Colors.grey[300]!),
              ),
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildBedroomsSection() {
    final options = [null, 1, 2, 3, 4];
    final labels = ['Any', '1', '2', '3', '4+'];

    return Row(
      children: List.generate(options.length, (index) {
        final isSelected = _selectedBedrooms == options[index];

        return Expanded(
          child: GestureDetector(
            onTap: () => setState(() => _selectedBedrooms = options[index]),
            child: Container(
              margin:
                  EdgeInsets.only(right: index < options.length - 1 ? 8 : 0),
              padding: const EdgeInsets.symmetric(vertical: 12),
              decoration: BoxDecoration(
                color: isSelected
                    ? const Color(0xFF1E88E5).withValues(alpha: 0.1)
                    : Colors.white,
                borderRadius: BorderRadius.circular(8),
                border: Border.all(
                  color:
                      isSelected ? const Color(0xFF1E88E5) : Colors.grey[300]!,
                  width: isSelected ? 2 : 1,
                ),
              ),
              child: Center(
                child: Text(
                  labels[index],
                  style: TextStyle(
                    color:
                        isSelected ? const Color(0xFF1E88E5) : Colors.grey[600],
                    fontWeight: isSelected ? FontWeight.bold : FontWeight.w500,
                  ),
                ),
              ),
            ),
          ),
        );
      }),
    );
  }

  Widget _buildAlertSection() {
    return Container(
      margin: const EdgeInsets.all(16),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.grey[100],
        borderRadius: BorderRadius.circular(16),
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: const Color(0xFF1E88E5).withValues(alpha: 0.1),
              shape: BoxShape.circle,
            ),
            child: const Icon(Icons.notifications_active,
                color: Color(0xFF1E88E5), size: 20),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Save Search & Notify Me',
                    style: TextStyle(fontWeight: FontWeight.bold)),
                Text('Get alerts for new listings',
                    style: TextStyle(fontSize: 12, color: Colors.grey[600])),
              ],
            ),
          ),
          Switch(
            value: _saveAlert,
            onChanged: (value) => setState(() => _saveAlert = value),
            activeThumbColor: const Color(0xFF1E88E5),
          ),
        ],
      ),
    );
  }
}
