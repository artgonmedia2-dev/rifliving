import 'package:flutter/material.dart';
import '../../core/services/listings_service.dart';
import '../../core/models/listing.dart';
import '../../core/api_service.dart';
import 'components/listing_card.dart';
import 'components/featured_carousel.dart';
import 'components/category_selector.dart';
import 'components/top_semsars_list.dart';
import '../search/advanced_filters_screen.dart';
import '../../core/auth_provider.dart';
import 'package:provider/provider.dart';
import 'add_listing_screen.dart';
import '../notifications/notification_screen.dart';
import '../../core/theme.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  List<Listing> _listings = [];
  List<Listing> _featuredListings = [];
  bool _isLoading = true;
  String _selectedCategory = 'all';
  final TextEditingController _searchController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _loadAllData();
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _loadAllData() async {
    setState(() => _isLoading = true);
    await Future.wait([
      _fetchFeaturedListings(),
      _fetchListings(),
    ]);
    if (mounted) {
      setState(() => _isLoading = false);
    }
  }

  Future<void> _fetchFeaturedListings() async {
    try {
      final featured =
          await ListingsService.getListings(filters: {'is_featured': 'true'});
      if (mounted) {
        setState(() => _featuredListings = featured);
      }
    } catch (e) {
      debugPrint('Error fetching data: $e');
    }
  }

  Future<void> _fetchListings() async {
    try {
      Map<String, dynamic>? filters = {};

      // Filtre Recherche
      if (_searchController.text.isNotEmpty) {
        filters['search'] = _searchController.text;
      }

      // Logique de mapping des catégories mixte (Type vs Categorie)
      if (_selectedCategory != 'all') {
        if (['vente', 'location'].contains(_selectedCategory)) {
          filters['type'] = _selectedCategory;
        } else {
          filters['category'] = _selectedCategory;
        }
      }

      final listings = await ListingsService.getListings(filters: filters);

      if (mounted) {
        setState(() => _listings = listings);
      }
    } on ApiException catch (e) {
      _showError(e.message);
    } catch (e) {
      _showError('Erreur inattendue lors du chargement');
    }
  }

  void _onCategorySelected(String category) {
    if (_selectedCategory == category) return;
    setState(() {
      _selectedCategory = category;
      _isLoading = true;
    });
    _fetchListings().then((_) {
      if (mounted) setState(() => _isLoading = false);
    });
  }

  void _showError(String message) {
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(message), backgroundColor: Colors.red),
      );
    }
  }

  void _applyAdvancedFilters(Map<String, dynamic> filters) {
    setState(() => _isLoading = true);

    // Build filter map for API
    Map<String, dynamic> apiFilters = {};

    if (filters['type'] != null && filters['type'] != 'all') {
      apiFilters['category'] = filters['type'];
    }
    if (filters['minPrice'] != null) {
      apiFilters['min_price'] = filters['minPrice'];
    }
    if (filters['maxPrice'] != null) {
      apiFilters['max_price'] = filters['maxPrice'];
    }
    if (filters['bedrooms'] != null) {
      apiFilters['rooms'] = filters['bedrooms'];
    }
    if (filters['minSurface'] != null) {
      apiFilters['min_surface'] = filters['minSurface'];
    }
    if (filters['maxSurface'] != null) {
      apiFilters['max_surface'] = filters['maxSurface'];
    }

    // Fetch with filters
    ListingsService.getListings(filters: apiFilters).then((listings) {
      if (mounted) {
        setState(() {
          _listings = listings;
          _isLoading = false;
        });
      }
    }).catchError((e) {
      if (mounted) {
        setState(() => _isLoading = false);
        _showError('Erreur lors du filtrage');
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.grey[50],
      appBar: PreferredSize(
        preferredSize: const Size.fromHeight(0),
        child: AppBar(
          elevation: 0,
          backgroundColor: Colors.transparent,
        ),
      ),
      body: RefreshIndicator(
        onRefresh: _loadAllData,
        child: SingleChildScrollView(
          physics: const AlwaysScrollableScrollPhysics(),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Premium Header
              Padding(
                padding: const EdgeInsets.fromLTRB(20, 20, 20, 10),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'Welcome back,',
                          style: TextStyle(
                            color: Colors.grey[600],
                            fontSize: 14,
                            fontWeight: FontWeight.w500,
                          ),
                        ),
                        Text(
                          Provider.of<AuthProvider>(context).user?.name ??
                              'Searcher',
                          style: const TextStyle(
                            fontSize: 22,
                            fontWeight: FontWeight.bold,
                            letterSpacing: -0.5,
                          ),
                        ),
                      ],
                    ),
                    _buildNotificationIcon(),
                  ],
                ),
              ),

              // Search Bar Section
              Padding(
                padding: const EdgeInsets.all(20.0),
                child: Container(
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(16),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withValues(alpha: 0.05),
                        blurRadius: 20,
                        offset: const Offset(0, 10),
                      ),
                    ],
                  ),
                  child: TextField(
                    controller: _searchController,
                    textInputAction: TextInputAction.search,
                    onSubmitted: (value) {
                      setState(() => _isLoading = true);
                      _fetchListings();
                    },
                    decoration: InputDecoration(
                      hintText: 'Search by location, price...',
                      hintStyle:
                          TextStyle(color: Colors.grey[400], fontSize: 15),
                      prefixIcon: const Icon(Icons.search,
                          color: AppTheme.primaryColor),
                      suffixIcon: Container(
                        margin: const EdgeInsets.all(8),
                        decoration: BoxDecoration(
                          border: Border(
                              left: BorderSide(color: Colors.grey[200]!)),
                        ),
                        child: IconButton(
                          icon: const Icon(Icons.tune, color: Colors.grey),
                          onPressed: () async {
                            final filters =
                                await Navigator.push<Map<String, dynamic>>(
                              context,
                              MaterialPageRoute(
                                builder: (_) => const AdvancedFiltersScreen(),
                              ),
                            );
                            if (filters != null && mounted) {
                              _applyAdvancedFilters(filters);
                            }
                          },
                        ),
                      ),
                      border: InputBorder.none,
                      contentPadding: const EdgeInsets.symmetric(vertical: 15),
                    ),
                  ),
                ),
              ),

              // Categories
              CategorySelector(
                selectedCategory: _selectedCategory,
                onCategorySelected: _onCategorySelected,
              ),
              const SizedBox(height: 16),

              // Featured Section
              if (_featuredListings.isNotEmpty) ...[
                FeaturedCarousel(listings: _featuredListings),
                const SizedBox(height: 16),
              ],

              // Top Semsars
              const TopSemsarsList(),
              const SizedBox(height: 16),

              // Main List Header
              Padding(
                padding:
                    const EdgeInsets.symmetric(horizontal: 16.0, vertical: 8.0),
                child: Text(
                  _selectedCategory == 'all'
                      ? 'Recent Listings'
                      : 'Results for ${_selectedCategory.toUpperCase()}',
                  style: const TextStyle(
                      fontSize: 20, fontWeight: FontWeight.bold),
                ),
              ),

              // Main List Content
              _isLoading
                  ? const SizedBox(
                      height: 200,
                      child: Center(child: CircularProgressIndicator()))
                  : _listings.isEmpty
                      ? SizedBox(
                          height: 300,
                          child: Center(
                              child: Column(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Icon(Icons.search_off,
                                  size: 64, color: Colors.grey[300]),
                              const SizedBox(height: 16),
                              Text(
                                'Aucune annonce trouvée',
                                style: TextStyle(
                                    color: Colors.grey[600],
                                    fontSize: 18,
                                    fontWeight: FontWeight.w500),
                              ),
                              const SizedBox(height: 8),
                              TextButton(
                                onPressed: _loadAllData,
                                child: const Text('Réessayer'),
                              ),
                            ],
                          )))
                      : ListView.builder(
                          padding: const EdgeInsets.symmetric(horizontal: 16),
                          shrinkWrap:
                              true, // Important dans un SingleChildScrollView
                          physics:
                              const NeverScrollableScrollPhysics(), // Scroll géré par le parent
                          itemCount: _listings.length,
                          itemBuilder: (context, index) {
                            return ListingCard(listing: _listings[index]);
                          },
                        ),
              const SizedBox(height: 20),
            ],
          ),
        ),
      ),
      floatingActionButton: _canAddListing(context)
          ? FloatingActionButton(
              onPressed: () async {
                final result = await Navigator.push<bool>(
                  context,
                  MaterialPageRoute(builder: (_) => const AddListingScreen()),
                );
                if (result == true) {
                  _loadAllData();
                }
              },
              child: const Icon(Icons.add),
            )
          : null,
    );
  }

  bool _canAddListing(BuildContext context) {
    final authProvider = Provider.of<AuthProvider>(context, listen: false);
    final user = authProvider.user;
    if (user == null) return false;
    return ['semsar', 'proprietaire', 'admin'].contains(user.role);
  }

  Widget _buildNotificationIcon() {
    return GestureDetector(
      onTap: () {
        Navigator.of(context).push(
          MaterialPageRoute(builder: (_) => const NotificationScreen()),
        );
      },
      child: Container(
        width: 45,
        height: 45,
        decoration: BoxDecoration(
          color: Colors.white,
          shape: BoxShape.circle,
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.05),
              blurRadius: 10,
              offset: const Offset(0, 4),
            ),
          ],
        ),
        child: Stack(
          alignment: Alignment.center,
          children: [
            const Icon(Icons.notifications_outlined,
                color: Colors.black, size: 24),
            Positioned(
              top: 12,
              right: 12,
              child: Container(
                width: 8,
                height: 8,
                decoration: const BoxDecoration(
                  color: Colors.red,
                  shape: BoxShape.circle,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
