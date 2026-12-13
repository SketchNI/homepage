import mitt from 'mitt'

type Events = {
    notification: {
        message: string
    }
    refresh: undefined,
    theme: {
        option: string,
        value: string
    },
    search: {
        option: string
        value: string,
        url: string,
    }
}

const emitter = mitt<Events>()

export default emitter
