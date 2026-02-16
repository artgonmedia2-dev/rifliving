import 'package:flutter/material.dart';
import '../../generated/app_localizations.dart';
import 'package:intl/intl.dart';

class NotificationScreen extends StatefulWidget {
  const NotificationScreen({super.key});

  @override
  State<NotificationScreen> createState() => _NotificationScreenState();
}

class _NotificationScreenState extends State<NotificationScreen> {
  // En attendant une vraie API de notifications stockées en DB
  final List<Map<String, dynamic>> _mockNotifications = [
    {
      'id': 1,
      'title': 'Visite Confirmée',
      'body':
          'Votre visite pour "Appartement Marina" a été acceptée par l\'agent.',
      'time': DateTime.now().subtract(const Duration(hours: 2)),
      'type': 'booking',
      'isRead': false,
    },
    {
      'id': 2,
      'title': 'Nouveau Message',
      'body': 'L\'agent vous a envoyé un message concernant votre offre.',
      'time': DateTime.now().subtract(const Duration(days: 1)),
      'type': 'chat',
      'isRead': true,
    },
  ];

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context)!;

    return Scaffold(
      appBar: AppBar(
        title: Text(l10n.notifications),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 0,
      ),
      body: _mockNotifications.isEmpty
          ? Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.notifications_off_outlined,
                      size: 64, color: Colors.grey[400]),
                  const SizedBox(height: 16),
                  Text(
                    'Aucune notification',
                    style: TextStyle(color: Colors.grey[600], fontSize: 16),
                  ),
                ],
              ),
            )
          : ListView.separated(
              padding: const EdgeInsets.all(16),
              itemCount: _mockNotifications.length,
              separatorBuilder: (context, index) => const Divider(),
              itemBuilder: (context, index) {
                final notif = _mockNotifications[index];
                return ListTile(
                  contentPadding: EdgeInsets.zero,
                  leading: CircleAvatar(
                    backgroundColor: notif['type'] == 'booking'
                        ? Colors.blue.withValues(alpha: 0.1)
                        : Colors.green.withValues(alpha: 0.1),
                    child: Icon(
                      notif['type'] == 'booking'
                          ? Icons.calendar_today
                          : Icons.chat,
                      color: notif['type'] == 'booking'
                          ? Colors.blue
                          : Colors.green,
                      size: 20,
                    ),
                  ),
                  title: Text(
                    notif['title'],
                    style: TextStyle(
                      fontWeight:
                          notif['isRead'] ? FontWeight.normal : FontWeight.bold,
                    ),
                  ),
                  subtitle: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const SizedBox(height: 4),
                      Text(notif['body']),
                      const SizedBox(height: 4),
                      Text(
                        DateFormat.yMMMd().add_Hm().format(notif['time']),
                        style: TextStyle(fontSize: 12, color: Colors.grey[500]),
                      ),
                    ],
                  ),
                  onTap: () {
                    setState(() {
                      notif['isRead'] = true;
                    });
                  },
                );
              },
            ),
    );
  }
}
