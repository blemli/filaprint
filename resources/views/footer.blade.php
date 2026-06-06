<footer class="filaprint-footer">
    <div class="filaprint-footer-row">
        @if (! empty($data['url']))
            <span class="filaprint-footer-url">{{ $data['url'] }}</span>
        @endif

        @if (! empty($data['date']))
            <span class="filaprint-footer-date">
                {{ __('filaprint::filaprint.footer.printed_at', ['date' => $data['date']->isoFormat('LLL')]) }}
            </span>
        @endif

        @if (! empty($data['user']))
            <span class="filaprint-footer-user">
                {{ __('filaprint::filaprint.footer.printed_by', ['user' => $data['user']]) }}
            </span>
        @endif
    </div>
</footer>
