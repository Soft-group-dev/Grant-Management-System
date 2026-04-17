import { onBeforeUnmount, onMounted, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'

const STORAGE_KEY = 'grantform:last_notification_id'

export function useNotificationsPoll({ intervalMs = 8000 } = {}) {
  const page = usePage()
  const isRunning = ref(false)

  let timerId = null

  const getLastSeenId = () => {
    try {
      return localStorage.getItem(STORAGE_KEY)
    } catch {
      return null
    }
  }

  const setLastSeenId = (id) => {
    try {
      localStorage.setItem(STORAGE_KEY, id)
    } catch {
      // ignore
    }
  }

  const pollOnce = async () => {
    const user = page.props?.auth?.user
    if (!user) {
      return
    }

    try {
      const res = await fetch('/notifications/poll', {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
      })

      if (!res.ok) {
        return
      }

      const data = await res.json()
      const latest = Array.isArray(data.latest) ? data.latest : []
      const newest = latest[0]
      if (!newest?.id) {
        return
      }

      const lastSeen = getLastSeenId()
      if (lastSeen && lastSeen === newest.id) {
        return
      }

      // First time after login/page load: set baseline, don't spam.
      if (!lastSeen) {
        setLastSeenId(newest.id)
        return
      }

      setLastSeenId(newest.id)
      if (newest.message) {
        toast.success(newest.message)
      }
    } catch {
      // ignore network errors
    }
  }

  const start = () => {
    if (isRunning.value) {
      return
    }

    isRunning.value = true
    pollOnce()
    timerId = window.setInterval(pollOnce, intervalMs)
  }

  const stop = () => {
    isRunning.value = false
    if (timerId) {
      window.clearInterval(timerId)
      timerId = null
    }
  }

  onMounted(start)
  onBeforeUnmount(stop)

  return { start, stop, isRunning }
}

