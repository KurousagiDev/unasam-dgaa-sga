<q-item href="{{$route}}" clickable tag="a">
    @if(isset($icon))
        <q-item-section avatar>
            <q-icon name="{{$icon}}"></q-icon>
        </q-item-section>
    @endif
    <q-item-section>
        <q-item-label>{{$title}}</q-item-label>
        @if(isset($caption))
            <q-item-label caption>{{$caption}}</q-item-label>
        @endif
    </q-item-section>
    @if(isset($new) && $new)
        <q-item-section side>
            <q-badge color="green" label="P"></q-badge>
        </q-item-section>
    @endif
</q-item>