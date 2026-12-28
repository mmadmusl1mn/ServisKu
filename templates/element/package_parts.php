<fieldset class="mt-4 pt-3 border-top" id="package-parts">
    <legend class="h6">Default parts</legend>
    <p class="small text-muted">These quantities are suggested on new service records. Existing invoices stay unchanged.</p>
    <div id="package-rows">
        <?php foreach (array_merge(array_values($lines), [[]]) as $i => $line): ?>
            <?php $blank = $i === count($lines); ?>
            <?php if ($blank): ?><template id="package-template"><?php endif; ?>
            <div class="row g-2 mb-2 align-items-end" data-package-row>
                <label class="col-12 col-sm-7">Catalogue part
                    <select class="form-select" name="package_parts[<?= $i ?>][part_id]" required>
                        <option value="">Select a part</option>
                        <?php foreach ($catalogue as $part): ?>
                            <option value="<?= (int)$part->id ?>" <?= (int)($line['part_id'] ?? 0) === (int)$part->id ? 'selected' : '' ?>>
                                <?= h($part->part_no . ' — ' . $part->name) ?> · RM <?= number_format((float)$part->unit_price, 2) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="col-6 col-sm-2">Qty
                    <input class="form-control" type="number" min="1" max="65535" required
                        name="package_parts[<?= $i ?>][quantity]" value="<?= (int)($line['quantity'] ?? 1) ?>">
                </label>
                <div class="col-6 col-sm-3">
                    <button type="button" class="btn btn-outline-danger" data-remove-default>Remove</button>
                </div>
            </div>
            <?php if ($blank): ?></template><?php endif; ?>
        <?php endforeach; ?>
    </div>
    <button type="button" class="btn sk-btn-tonal" id="add-default">+ Add Part</button>
    <input type="hidden" name="package_complete" value="1">
</fieldset>
