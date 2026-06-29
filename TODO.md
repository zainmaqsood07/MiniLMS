# MiniLMS Project Todo and Working Flow

## 1. Project Overview
MiniLMS is a full-stack learning management system with:
- React Native frontend
- Laravel backend
- Authentication via Sanctum tokens
- Local storage for session persistence

## 2. Todo List

### Frontend
- [x] Set up React Native app entry point
- [x] Create navigation structure
- [x] Add login screen
- [x] Add register screen
- [x] Add forgot password screen
- [x] Connect login/register to backend APIs
- [x] Save auth token locally
- [x] Show dashboard data from backend
- [x] Show profile data from backend
- [x] Add logout functionality

### Backend
- [x] Create Laravel API routes
- [x] Add register/login/logout/me endpoints
- [x] Add profile endpoint
- [x] Add dashboard endpoint
- [x] Add role-based example endpoints
- [x] Add Sanctum authentication support

## 3. Working Process of the Project

### App Startup
- The app starts from App.tsx.
- It wraps the app in SafeAreaProvider and loads AppNavigator.

### Navigation Flow
- AppNavigator checks whether a token exists in local storage.
- If a token exists, the user is treated as authenticated and MainNavigator is shown.
- If no token exists, AuthNavigator is shown.

### Authentication Flow
- Login screen collects email and password.
- It sends the data to the backend login API.
- On success, the token and user data are saved locally.
- Register screen collects user details and sends them to the backend register API.
- On success, the user is logged in automatically.

### API Communication
- apiClient is the shared Axios instance.
- It points to the Laravel backend.
- It automatically adds the saved token to every authenticated request.

### Dashboard Flow
- Dashboard screen calls the backend dashboard endpoint.
- It displays the logged-in user information and basic stats.

### Profile Flow
- Profile screen calls the backend profile endpoint.
- It shows the current user’s name, email, and role.

### Logout Flow
- Settings screen contains a logout button.
- Clicking it clears the saved token and user data.
- The app returns to the auth screens.

## 4. Main Files and Their Purpose

### Frontend
- App.tsx → app entry point
- src/navigation/AppNavigator.tsx → decides auth vs main navigation
- src/navigation/AuthNavigator.tsx → login/register/forgot password screens
- src/navigation/MainNavigator.tsx → dashboard/profile/settings tabs
- src/services/apiClient.ts → shared API client
- src/services/authService.ts → login/register/logout API calls
- src/features/auth/screens/LoginScreen.tsx → login UI and logic
- src/features/auth/screens/RegisterScreen.tsx → register UI and logic
- src/features/dashboard/screens/DashboardScreen.tsx → dashboard UI and data fetch
- src/features/profile/screens/ProfileScreen.tsx → profile UI and data fetch
- src/features/profile/screens/SettingsScreen.tsx → logout UI
- src/storage/asyncStorage.ts → local token/user storage

### Backend
- routes/api.php → API route definitions
- app/Http/Controllers/Api/AuthController.php → login/register/logout/me logic
- app/Http/Controllers/Api/ProfileController.php → profile logic
- app/Http/Controllers/Api/DashboardController.php → dashboard logic

## 5. Simple Explanation in Urdu
Is project mein:
- frontend user ko interface provide karta hai
- backend uski authentication aur data manage karta hai
- token save karke app remember karta hai
- login ke baad user dashboard aur profile dekh sakta hai
- logout karne par session clear ho jati hai

