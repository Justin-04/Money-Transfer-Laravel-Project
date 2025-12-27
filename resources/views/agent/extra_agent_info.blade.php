<div>
    This is the view to add extra agent info. ( the commission_rate and the general location )

    <form method="POST" action="{{ route('agent.extra_info.store') }}">
        @csrf
        <div class="mb-3">
            <label for="commission_rate" class="form-label">Commission Rate (%)</label>
            <input type="number" step="0.01" class="form-control" id="commission_rate" name="commission_rate" required>
        </div>
        <div class="mb-3">
            <label for="general_location" class="form-label">General Location</label>
            <input type="text" class="form-control" id="general_location" name="location" required>
        </div>
        <button type="submit" class="btn btn-primary">Save Info</button>
    </form>

</div>
