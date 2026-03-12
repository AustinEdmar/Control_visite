<template>
    <div class="notification-wrapper">
      <button class="bell-icon" @click.stop="toggleNotifications">
        <svg 
          width="24" 
          height="24" 
          viewBox="0 0 24 24" 
          fill="none" 
          stroke="currentColor" 
          stroke-width="2"
          class="bell-svg"
        >
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
          <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>
        <span v-if="notifications.length" class="notification-badge">
          {{ notifications.length }}
        </span>
      </button>
  
      <transition name="fade">
        <div v-if="isOpen" class="notification-dropdown">
          <div class="dropdown-header card-header-1 ">
            <h3 class="text-white">Notificações</h3>
            <button 
              v-if="notifications.length" 
              @click="markAllAsRead" 
              class="mark-all-read text-white"
            >
              Marcar todas como lidas
            </button>
          </div>
          
          <div v-if="notifications.length" class="notification-list">
            <div 
              v-for="notification in notifications" 
              :key="notification.id"
              class="notification-item"
              :class="{ 'unread': !notification.read }"
              @click="markAsRead(notification.id)"
            >
              <div class="notification-content">
                <div class="notification-title">{{ notification.title }}</div>
                    <div class="notification-message">{{ "Visita para: " + notification.user_name }}</div>
                <div class="notification-message">{{ "Motivo: " + notification.motive }}</div>
                <div class="notification-time">{{ notification.time }}</div>
              </div>
            </div>
          </div>
          
          <div v-else class="empty-state">
            <p>Nenhuma notificação no momento</p>
          </div>
        </div>
      </transition>
    </div>
  </template>
  
  <script>
  export default {
    name: 'NotificationBell',
    
    data() {
      return {
        isOpen: false,
    notifications: [] // começa vazio
      }
    },
  
    mounted() {
      document.addEventListener('click', this.handleClickOutside)

  window.Echo.channel('chat')
    .listen('.message.sent', (e) => {
      this.handleIncomingNotification(e)
    })


    
    },

  
    beforeDestroy() {
      document.removeEventListener('click', this.handleClickOutside)
    },
  
    methods: {
       handleIncomingNotification(e) {
    this.notifications.unshift({
      id: Date.now(),
      title: "Notificação",
      user_name: typeof e.message === 'string' ? e.message.user_name : JSON.stringify(e.message.user_name),
      motive: typeof e.message === 'string' ? e.message.motive : JSON.stringify(e.message.motive),
      time: "Agora mesmo",
      read: false
    })
  },

  markAsRead(id) {
  const index = this.notifications.findIndex(n => n.id === id)
  if (index !== -1) {
    this.notifications[index].read = true
  }
},
      toggleNotifications() {
        this.isOpen = !this.isOpen
      },
  
      handleClickOutside(event) {
        const dropdown = this.$el.querySelector('.notification-dropdown')
        const bellIcon = this.$el.querySelector('.bell-icon')
        
        if (this.isOpen && 
            !dropdown?.contains(event.target) && 
            !bellIcon?.contains(event.target)) {
          this.isOpen = false
        }
      },
  
      markAsRead(id) {
        const notification = this.notifications.find(n => n.id === id)
        if (notification) {
          notification.read = true
        }
      },
  
      markAllAsRead() {
        this.notifications.forEach(notification => {
          notification.read = true
        })
      }
    }
  }
  </script>
  
  <style scoped>

.card-header-1 {
  background: var(--background-header);

  
}
  .notification-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 20px;
  }
  
  .bell-icon {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    background: none;
    border: none;
    cursor: pointer;
    padding: 8px;
    border-radius: 50%;
    transition: background-color 0.2s ease;
  }
  
  .bell-icon:hover {
    background-color: rgb(243, 243, 217);
  }
  
  .bell-svg {
    color: yellow;
    
  }
  
  .notification-badge {
    position: absolute;
    top: 0;
    right: 0;
    background-color: #ef4444;
    color: white;
    font-size: 12px;
    font-weight: bold;
    min-width: 22px;
    height: 22px;
    padding: 0 4px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: translate(5%, -20%);
  }
  
  .notification-dropdown {
    position: absolute;
    right: 0;
    top: calc(100% + 10px);
    width: 320px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 
                0 2px 4px -1px rgba(0, 0, 0, 0.06);
    border: 1px solid var(--background-header) !important;

  
    z-index: 1000;
  }
  
  .dropdown-header {
    padding: 16px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  
  .dropdown-header h3 {
    font-size: 16px;
    font-weight: 600;
    color: #1f2937;
    margin: 0;
  }
  
  .mark-all-read {
    background: none;
    border: none;
    color: #6b7280;
    font-size: 12px;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 4px;
  }
  
  .mark-all-read:hover {
    background-color: rgb(231, 128, 128);
  }
  
  .notification-list {
    max-height: 384px;
    overflow-y: auto;
  }
  
  .notification-item {
    padding: 16px;
    border-bottom: 1px solid #e5e7eb;
    cursor: pointer;
    transition: background-color 0.2s ease;
  }
  
  .notification-item:hover {
    background-color: #f9fafb;
  }
  
  .notification-item.unread {
    background-color: #f3f4f6;
  }
  
  .notification-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }
  
  .notification-title {
    font-weight: 600;
    color: #1f2937;
  }
  
  .notification-message {
    color: #6b7280;
    font-size: 14px;
  }
  
  .notification-time {
    color: #9ca3af;
    font-size: 12px;
  }
  
  .empty-state {
    padding: 32px 16px;
    text-align: center;
    color: #6b7280;
  }
  
  /* Transition animations */
  .fade-enter-active, .fade-leave-active {
    transition: opacity 0.2s ease, transform 0.2s ease;
  }
  
  .fade-enter, .fade-leave-to {
    opacity: 0;
    transform: translateY(-10px);
  }



  
  </style>