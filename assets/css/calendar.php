<style>
/* 🔹 Responsividad para el calendario en móviles */
@media (max-width: 768px) {
    #calendar {
        font-size: 0.8rem !important;
        padding: 0.5rem !important;
    }

    .fc-toolbar {
        flex-direction: column !important;
        gap: 0.5rem;
    }

    .fc-toolbar-title {
        font-size: 1.1rem !important;
    }

    .fc-button {
        font-size: 0.75rem !important;
        padding: 0.25rem 0.5rem !important;
    }

    .fc-col-header-cell-cushion,
    .fc-daygrid-day-number {
        font-size: 0.7rem !important;
    }

    .fc-daygrid-day {
        min-height: 60px !important;
    }

    /* Asegura que el calendario no se corte horizontalmente */
    #calendar .fc {
        width: 100% !important;
        overflow-x: auto;
    }
}
</style>