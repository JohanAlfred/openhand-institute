import { View, Text, StyleSheet } from 'react-native';
import { useAuthStore } from '@/stores/authStore';

export default function ScanScreen() {
  const { user } = useAuthStore();
  const isStaff = user?.role === 'staff';

  return (
    <View style={styles.container}>
      <View style={styles.content}>
        <Text style={styles.icon}>📷</Text>
        <Text style={styles.title}>QR Scanner</Text>
        <Text style={styles.description}>
          {isStaff 
            ? 'Scan student QR codes to record attendance'
            : 'Your QR code will be displayed here for scanning'
          }
        </Text>
        {isStaff && (
          <View style={styles.buttonContainer}>
            <View style={styles.placeholder}>
              <Text style={styles.placeholderText}>Camera viewfinder</Text>
            </View>
          </View>
        )}
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#ffffff',
    paddingTop: 50,
  },
  content: {
    flex: 1,
    alignItems: 'center',
    padding: 24,
  },
  icon: {
    fontSize: 64,
    marginBottom: 16,
  },
  title: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#1a1a1a',
    marginBottom: 8,
  },
  description: {
    fontSize: 14,
    color: '#666',
    textAlign: 'center',
    marginBottom: 24,
  },
  buttonContainer: {
    width: '100%',
    marginTop: 16,
  },
  placeholder: {
    backgroundColor: '#f8f8f8',
    borderRadius: 16,
    padding: 40,
    alignItems: 'center',
    borderWidth: 2,
    borderColor: '#e5e5e5',
    borderStyle: 'dashed',
  },
  placeholderText: {
    color: '#999',
    fontSize: 14,
  },
});