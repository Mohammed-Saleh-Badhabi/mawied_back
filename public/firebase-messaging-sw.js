importScripts('https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging-compat.js');

// قم بوضع إعدادات فايربيس الخاصة بك هنا
const firebaseConfig = {
  apiKey: "AIzaSyATgteOkKnN3K4Dmd1q_LDtTyO6UA4MV-Y",
  authDomain: "kideny-befor-now.firebaseapp.com",
  projectId: "kideny-befor-now",
  storageBucket: "kideny-befor-now.firebasestorage.app",
  messagingSenderId: "392170946581",
  appId: "1:392170946581:web:71a79db962c04476284e1c" 
};

firebase.initializeApp(firebaseConfig);

const messaging = firebase.messaging();

messaging.onBackgroundMessage(function(payload) {
  console.log('[firebase-messaging-sw.js] Received background message ', payload);
  const notificationTitle = payload.notification.title;
  const notificationOptions = {
    body: payload.notification.body,
    icon: '/favicon.ico'
  };

  self.registration.showNotification(notificationTitle, notificationOptions);
});
