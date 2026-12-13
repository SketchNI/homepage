export default interface Weather {
    weather: Condition[]
    main: {
        temp: number;
        feels_like: number;
        temp_min: number;
        temp_max: number;
    }
    name: string;
}

interface Condition {
    id: number;
    main: string;
    description: string;
    icon: string;
}
