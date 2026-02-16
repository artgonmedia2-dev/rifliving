class Message {
  final int id;
  final int senderId;
  final int receiverId;
  final int? listingId;
  final String content;
  final DateTime createdAt;
  final bool isRead;

  Message({
    required this.id,
    required this.senderId,
    required this.receiverId,
    this.listingId,
    required this.content,
    required this.createdAt,
    this.isRead = false,
  });

  factory Message.fromJson(Map<String, dynamic> json) {
    return Message(
      id: json['id'],
      senderId: json['sender_id'],
      receiverId: json['receiver_id'],
      listingId: json['listing_id'],
      content: json['message'] ?? json['content'] ?? '',
      createdAt: DateTime.parse(json['created_at']),
      isRead: json['is_read'] == true || json['is_read'] == 1,
    );
  }

  Map<String, dynamic> toJson() => {
        'id': id,
        'sender_id': senderId,
        'receiver_id': receiverId,
        'listing_id': listingId,
        'message': content,
        'created_at': createdAt.toIso8601String(),
        'is_read': isRead,
      };
}

class Conversation {
  final int userId;
  final String userName;
  final String? userAvatar;
  final int? listingId;
  final String? listingTitle;
  final Message? lastMessage;
  final int unreadCount;

  Conversation({
    required this.userId,
    required this.userName,
    this.userAvatar,
    this.listingId,
    this.listingTitle,
    this.lastMessage,
    this.unreadCount = 0,
  });

  factory Conversation.fromJson(Map<String, dynamic> json) {
    final otherUser = json['other_user'] ?? {};
    return Conversation(
      userId: otherUser['id'] ?? 0,
      userName: otherUser['name'] ?? 'User',
      userAvatar: otherUser['avatar'],
      listingId: json['listing_id'],
      listingTitle: json['listing_title'],
      lastMessage: json['last_message'] != null
          ? Message.fromJson(json['last_message'])
          : null,
      unreadCount: json['unread_count'] ?? 0,
    );
  }
}
