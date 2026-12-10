<x-forms.input :id="$prefijo . '_nombre'" name="nombre" label="Nombre" maxlength="255" required size="sm" rows="lg:2 df:1" />
<x-forms.textarea :id="$prefijo . '_descripcion'" name="descripcion" label="Descripción" maxlength="255" size="sm" rows="lg:2 df:1" />
<x-forms.input :id="$prefijo . '_precio'" name="precio" label="Precio" type="number" min="0" max="99999999.99" step="0.01" value="0" required size="sm" />
<x-forms.input :id="$prefijo . '_max_compra'" name="max_compra" label="Máximo por compra" type="number" min="0" max="2147483647" value="0" required size="sm" />
<x-forms.file-input :id="$prefijo . '_icono'" name="icono" label="Icono" accept="image/jpeg,image/png,image/webp" size="sm" />
<x-forms.file-input :id="$prefijo . '_banner'" name="banner" label="Banner" accept="image/jpeg,image/png,image/webp" size="sm" />
<input type="hidden" name="visible" value="0">
<x-forms.switch :id="$prefijo . '_visible'" name="visible" label="Visible" size="sm" />
<input type="hidden" name="stockable" value="0">
<x-forms.switch :id="$prefijo . '_stockable'" name="stockable" label="Controlar stock" checked size="sm" />
<x-forms.input :id="$prefijo . '_stock'" name="stock" label="Stock" type="number" min="0" max="2147483647" value="0" required size="sm" rows="lg:2 df:1" />
