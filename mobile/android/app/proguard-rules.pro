# Pusher client uses SLF4J which references an optional binding class
-dontwarn org.slf4j.**
-keep class org.slf4j.** { *; }
