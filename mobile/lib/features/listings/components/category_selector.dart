import 'package:flutter/material.dart';

class CategorySelector extends StatelessWidget {
  final String selectedCategory;
  final Function(String) onCategorySelected;

  const CategorySelector({
    super.key,
    required this.selectedCategory,
    required this.onCategorySelected,
  });

  final List<Map<String, String>> categories = const [
    {'label': 'All', 'value': 'all'},
    {'label': 'Buy', 'value': 'vente'},
    {'label': 'Rent', 'value': 'location'},
    {'label': 'Commercial', 'value': 'local_commercial'},
    {'label': 'Land', 'value': 'terrain'},
  ];

  @override
  Widget build(BuildContext context) {
    return SizedBox(
      height: 50,
      child: ListView.separated(
        padding: const EdgeInsets.symmetric(horizontal: 16),
        scrollDirection: Axis.horizontal,
        itemCount: categories.length,
        separatorBuilder: (_, __) => const SizedBox(width: 8),
        itemBuilder: (context, index) {
          final cat = categories[index];
          final isSelected = selectedCategory == cat['value'];

          return Padding(
            padding: const EdgeInsets.only(bottom: 8.0),
            child: ActionChip(
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
              label: Text(
                cat['label']!,
                style: TextStyle(
                  color: isSelected ? Colors.white : Colors.grey[600],
                  fontWeight: isSelected ? FontWeight.bold : FontWeight.w600,
                  fontSize: 14,
                ),
              ),
              backgroundColor:
                  isSelected ? const Color(0xFF135BEC) : Colors.white,
              elevation: isSelected ? 4 : 0,
              shadowColor: const Color(0xFF135BEC).withValues(alpha: 0.3),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(100),
                side: BorderSide(
                  color:
                      isSelected ? const Color(0xFF135BEC) : Colors.grey[200]!,
                ),
              ),
              onPressed: () => onCategorySelected(cat['value']!),
            ),
          );
        },
      ),
    );
  }
}
