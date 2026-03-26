import { View, Text, StyleSheet, ScrollView } from 'react-native';
import { useAuthStore } from '@/stores/authStore';

export default function ScheduleScreen() {
  const { user } = useAuthStore();

  const mockSchedule = [
    { id: 1, time: '08:30 - 10:00', subject: 'Physics', batch: 'AL Physics', status: 'completed' },
    { id: 2, time: '10:30 - 12:00', subject: 'Chemistry', batch: 'AL Chemistry', status: 'upcoming' },
    { id: 3, time: '13:00 - 14:30', subject: 'Math', batch: 'OL Math', status: 'upcoming' },
  ];

  return (
    <ScrollView style={styles.container}>
      <View style={styles.header}>
        <Text style={styles.title}>Schedule</Text>
        <Text style={styles.date}>Today, {new Date().toLocaleDateString()}</Text>
      </View>

      <View style={styles.content}>
        {mockSchedule.map((item) => (
          <View 
            key={item.id} 
            style={[
              styles.scheduleCard,
              item.status === 'completed' && styles.scheduleCardCompleted
            ]}
          >
            <View style={styles.timeContainer}>
              <Text style={styles.time}>{item.time}</Text>
              <View style={[
                styles.statusBadge,
                item.status === 'completed' ? styles.statusCompleted : styles.statusUpcoming
              ]}>
                <Text style={styles.statusText}>
                  {item.status === 'completed' ? 'Done' : 'Upcoming'}
                </Text>
              </View>
            </View>
            <Text style={styles.subject}>{item.subject}</Text>
            <Text style={styles.batch}>{item.batch}</Text>
          </View>
        ))}
      </View>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#ffffff',
  },
  header: {
    padding: 20,
    paddingTop: 50,
  },
  title: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#1a1a1a',
  },
  date: {
    fontSize: 14,
    color: '#666',
    marginTop: 4,
  },
  content: {
    padding: 16,
    gap: 12,
  },
  scheduleCard: {
    backgroundColor: '#f8f8f8',
    borderRadius: 16,
    padding: 16,
    borderWidth: 1,
    borderColor: '#e5e5e5',
  },
  scheduleCardCompleted: {
    opacity: 0.7,
  },
  timeContainer: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 8,
  },
  time: {
    fontSize: 14,
    fontWeight: '600',
    color: '#4a4a4a',
  },
  statusBadge: {
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: 8,
  },
  statusCompleted: {
    backgroundColor: '#dcfce7',
  },
  statusUpcoming: {
    backgroundColor: '#dbeafe',
  },
  statusText: {
    fontSize: 12,
    fontWeight: '500',
    color: '#4a4a4a',
  },
  subject: {
    fontSize: 18,
    fontWeight: '600',
    color: '#1a1a1a',
    marginBottom: 4,
  },
  batch: {
    fontSize: 14,
    color: '#666',
  },
});