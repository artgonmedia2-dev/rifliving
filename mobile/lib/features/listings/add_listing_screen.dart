import 'dart:io';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import '../../generated/app_localizations.dart';
import '../../core/services/listings_service.dart';
import '../../core/services/notification_service.dart';
import '../../core/api_service.dart';
import '../../core/utils/image_helper.dart';

class AddListingScreen extends StatefulWidget {
  const AddListingScreen({super.key});

  @override
  State<AddListingScreen> createState() => _AddListingScreenState();
}

class _AddListingScreenState extends State<AddListingScreen> {
  int _currentStep = 0;
  bool _isSubmitting = false;
  Map<String, String> _errors = {};
  final _formKey = GlobalKey<FormState>();

  // Controllers & State
  final _titleController = TextEditingController();
  final _priceController = TextEditingController();
  final _descriptionController = TextEditingController();
  final _surfaceController = TextEditingController();
  final _roomsController = TextEditingController();
  final _bathroomsController = TextEditingController();
  final _cityController = TextEditingController(text: 'Nador');
  final _districtController = TextEditingController();
  final _addressController = TextEditingController();

  String _type = 'vente';
  String _category = 'appartement';
  final List<File> _selectedImages = [];
  LatLng _selectedLocation = const LatLng(35.1685, -2.9341); // Nador center

  final ImagePicker _picker = ImagePicker();

  @override
  void dispose() {
    _titleController.dispose();
    _priceController.dispose();
    _descriptionController.dispose();
    _surfaceController.dispose();
    _roomsController.dispose();
    _bathroomsController.dispose();
    _cityController.dispose();
    _districtController.dispose();
    _addressController.dispose();
    super.dispose();
  }

  Future<void> _pickImages() async {
    final List<XFile> images = await _picker.pickMultiImage();
    if (images.isNotEmpty) {
      // Afficher un indicateur de chargement si nécessaire
      for (var xfile in images) {
        final compressedFile =
            await ImageHelper.compressImage(File(xfile.path));
        setState(() {
          _selectedImages.add(compressedFile);
        });
      }
    }
  }

  Future<void> _submit() async {
    final l10n = AppLocalizations.of(context)!;
    if (!_formKey.currentState!.validate()) return;
    if (_selectedImages.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Please add at least one photo')),
      );
      return;
    }

    setState(() => _isSubmitting = true);

    try {
      final Map<String, String> data = {
        'title': _titleController.text,
        'description': _descriptionController.text,
        'price': _priceController.text,
        'type': _type,
        'category': _category,
        'city': _cityController.text,
        'district': _districtController.text,
        'address': _addressController.text,
        'surface': _surfaceController.text,
        'rooms': _roomsController.text,
        'bathrooms': _bathroomsController.text,
        'latitude': _selectedLocation.latitude.toString(),
        'longitude': _selectedLocation.longitude.toString(),
      };

      await ListingsService.createListing(data, _selectedImages);

      // Notification locale
      await NotificationService.showNotification(
        id: 999,
        title: l10n.success,
        body: 'Votre annonce a été soumise et est en cours de modération.',
      );

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(l10n.success)),
        );
        Navigator.pop(context, true);
      }
    } on ApiException catch (e) {
      if (mounted) {
        setState(() {
          _errors = ApiService.flattenErrors(e.errors);
        });
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.message), backgroundColor: Colors.red),
        );
      }
    } finally {
      if (mounted) setState(() => _isSubmitting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context)!;

    return Scaffold(
      appBar: AppBar(
        title: Text(l10n.addListing),
      ),
      body: _isSubmitting
          ? const Center(child: CircularProgressIndicator())
          : Form(
              key: _formKey,
              child: Theme(
                data: Theme.of(context).copyWith(
                  colorScheme:
                      const ColorScheme.light(primary: Colors.blueAccent),
                ),
                child: Stepper(
                  type: StepperType.horizontal,
                  currentStep: _currentStep,
                  onStepContinue: () {
                    if (_currentStep < 3) {
                      setState(() => _currentStep += 1);
                    } else {
                      _submit();
                    }
                  },
                  onStepCancel: () {
                    if (_currentStep > 0) {
                      setState(() => _currentStep -= 1);
                    }
                  },
                  steps: [
                    Step(
                      title: const Text(''),
                      isActive: _currentStep >= 0,
                      label: Text(l10n.stepBasicInfo,
                          style: const TextStyle(fontSize: 10)),
                      content: _animateStep(_buildBasicInfo(l10n)),
                    ),
                    Step(
                      title: const Text(''),
                      isActive: _currentStep >= 1,
                      label: Text(l10n.stepDetails,
                          style: const TextStyle(fontSize: 10)),
                      content: _animateStep(_buildDetails(l10n)),
                    ),
                    Step(
                      title: const Text(''),
                      isActive: _currentStep >= 2,
                      label: Text(l10n.stepLocation,
                          style: const TextStyle(fontSize: 10)),
                      content: _animateStep(_buildLocation(l10n)),
                    ),
                    Step(
                      title: const Text(''),
                      isActive: _currentStep >= 3,
                      label: Text(l10n.stepPhotos,
                          style: const TextStyle(fontSize: 10)),
                      content: _animateStep(_buildPhotos(l10n)),
                    ),
                  ],
                ),
              ),
            ),
    );
  }

  Widget _animateStep(Widget child) {
    return AnimatedSwitcher(
      duration: const Duration(milliseconds: 400),
      transitionBuilder: (Widget child, Animation<double> animation) {
        return SlideTransition(
          position: Tween<Offset>(
            begin: const Offset(0.1, 0),
            end: Offset.zero,
          ).animate(animation),
          child: FadeTransition(opacity: animation, child: child),
        );
      },
      child: KeyedSubtree(
        key: ValueKey<int>(_currentStep),
        child: child,
      ),
    );
  }

  Widget _buildBasicInfo(AppLocalizations l10n) {
    return Column(
      children: [
        TextFormField(
          controller: _titleController,
          decoration: InputDecoration(
            labelText: l10n.title,
            errorText: _errors['title'],
          ),
          validator: (value) => value!.isEmpty ? 'Required' : null,
        ),
        DropdownButtonFormField<String>(
          initialValue: _type,
          decoration: InputDecoration(labelText: l10n.type),
          items: [
            DropdownMenuItem(value: 'vente', child: Text(l10n.sale)),
            DropdownMenuItem(value: 'location', child: Text(l10n.rent)),
          ],
          onChanged: (val) => setState(() => _type = val!),
        ),
        DropdownButtonFormField<String>(
          initialValue: _category,
          decoration: InputDecoration(labelText: l10n.category),
          items: [
            DropdownMenuItem(value: 'appartement', child: Text(l10n.apartment)),
            DropdownMenuItem(value: 'maison', child: Text(l10n.house)),
            DropdownMenuItem(value: 'terrain', child: Text(l10n.land)),
            DropdownMenuItem(
                value: 'local_commercial', child: Text(l10n.commercial)),
          ],
          onChanged: (val) => setState(() => _category = val!),
        ),
        TextFormField(
          controller: _priceController,
          decoration: InputDecoration(
            labelText: l10n.price,
            errorText: _errors['price'],
          ),
          keyboardType: TextInputType.number,
          validator: (value) => value!.isEmpty ? 'Required' : null,
        ),
      ],
    );
  }

  Widget _buildDetails(AppLocalizations l10n) {
    return Column(
      children: [
        TextFormField(
          controller: _surfaceController,
          decoration: InputDecoration(
            labelText: 'Surface (m²)',
            errorText: _errors['surface'],
          ),
          keyboardType: TextInputType.number,
        ),
        TextFormField(
          controller: _roomsController,
          decoration: InputDecoration(
            labelText: l10n.bedrooms,
            errorText: _errors['rooms'],
          ),
          keyboardType: TextInputType.number,
        ),
        TextFormField(
          controller: _bathroomsController,
          decoration: InputDecoration(
            labelText: l10n.bathrooms,
            errorText: _errors['bathrooms'],
          ),
          keyboardType: TextInputType.number,
        ),
        TextFormField(
          controller: _descriptionController,
          decoration: InputDecoration(labelText: l10n.description),
          maxLines: 4,
        ),
      ],
    );
  }

  Widget _buildLocation(AppLocalizations l10n) {
    return Column(
      children: [
        TextFormField(
          controller: _cityController,
          decoration: const InputDecoration(labelText: 'City'),
        ),
        TextFormField(
          controller: _districtController,
          decoration: const InputDecoration(labelText: 'District'),
        ),
        TextFormField(
          controller: _addressController,
          decoration: const InputDecoration(labelText: 'Address'),
          maxLines: 2,
        ),
        const SizedBox(height: 16),
        SizedBox(
          height: 200,
          child: GoogleMap(
            initialCameraPosition: CameraPosition(
              target: _selectedLocation,
              zoom: 13,
            ),
            onCameraMove: (pos) => _selectedLocation = pos.target,
            markers: {
              Marker(
                markerId: const MarkerId('selected'),
                position: _selectedLocation,
              ),
            },
          ),
        ),
      ],
    );
  }

  Widget _buildPhotos(AppLocalizations l10n) {
    return Column(
      children: [
        ElevatedButton.icon(
          onPressed: _pickImages,
          icon: const Icon(Icons.add_a_photo),
          label: const Text('Add Photos'),
        ),
        const SizedBox(height: 16),
        Wrap(
          spacing: 8,
          runSpacing: 8,
          children: _selectedImages.map((file) {
            return Stack(
              children: [
                Image.file(file, width: 100, height: 100, fit: BoxFit.cover),
                Positioned(
                  right: 0,
                  child: IconButton(
                    icon: const Icon(Icons.close, color: Colors.red),
                    onPressed: () {
                      setState(() {
                        _selectedImages.remove(file);
                      });
                    },
                  ),
                ),
              ],
            );
          }).toList(),
        ),
      ],
    );
  }
}
