<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['after'] = 'Sau {$a}';
$string['before'] = 'Trước {$a}';
$string['categoryincategory'] = 'Không thể di chuyển danh mục trong cùng một danh mục.';
$string['categorymoved'] = 'Danh mục đã được di chuyển thành công.';
$string['categorymovedto'] = 'Danh mục được chuyển đến <a href="{$a->url}">{$a->name}</a>.';
$string['confirmdelete'] = 'Xoá danh mục "{$a}"? Bất kỳ danh mục con nào cũng sẽ được chuyển đến danh mục gốc của danh mục này.';
$string['deletecategory'] = 'Xoá danh mục';
$string['descriptionnotdisplayed'] = 'Mô tả danh mục không được hiển thị';
$string['destinationcategory'] = 'Danh mục điểm đến';
$string['displaydescription'] = 'Mô tả danh mục được hiển thị';
$string['editcategoryname'] = 'Tên mới cho {$a}';
$string['editcategorynamehint'] = 'Chỉnh sửa tên danh mục';
$string['error:category'] = 'Bạn phải chọn một danh mục hợp lệ';
$string['idnumberexists'] = 'Số ID đã được sử dụng. Thay đổi nó để di chuyển hoặc cập nhật danh mục.';
$string['lastcategoryinthiscontext'] = 'Thể loại này là duy nhất trong bối cảnh này. Bạn cần thêm một danh mục khác nếu danh mục này muốn được di chuyển.';
$string['movecategory'] = 'Di chuyển {$a}';
$string['movequestions'] = 'Câu hỏi để di chuyển';
$string['movequestions:all'] = 'Tất cả các câu hỏi trong danh mục này ({$a})';
$string['movequestions:inuse'] = 'Các câu hỏi đang được sử dụng trong danh mục này ({$a})';
$string['movequestionsbeforedeleting'] = 'Di chuyển câu hỏi trước khi xoá danh mục';
$string['movequestionsexplanation'] = '<p>Danh mục <strong>{$a->name}</strong> chứa các câu hỏi (bao gồm mọi câu hỏi ẩn hoặc ngẫu nhiên).</p>
<ul>
<li>Tổng số câu hỏi: {$a->allcount}</li>
<li>Các câu hỏi đang sử dụng: {$a->inusecount}</li>
</ul>
<p>Chọn các câu hỏi cần giữ lại và danh mục để chuyển chúng vào. Mọi câu hỏi còn lại sẽ bị xoá cùng với danh mục.</p>';
$string['newchild'] = 'Là đứa con mới của {$a}';
$string['pluginname'] = 'Quản lý danh mục';
$string['privacy:preference:includesubcategories_filter_default'] = 'Cho biết liệu tuỳ chọn bộ lọc "Cũng hiển thị câu hỏi từ danh mục phụ" có được bật theo mặc định hay không khi người dùng xem ngân hàng câu hỏi.';
$string['privacy:preference:showdescriptions'] = 'Cờ để cho biết mô tả danh mục có được hiển thị hay không.';
$string['questionsubcategoriesdisplayed'] = 'Khi chọn các danh mục trong ngân hàng câu hỏi, tuỳ chọn "Cũng hiển thị câu hỏi từ các danh mục phụ" sẽ được sử dụng, do đó các câu hỏi từ các danh mục phụ sẽ được đưa vào kết quả lọc.';
$string['questionsubcategoriesnotdisplayed'] = 'Khi chọn các danh mục trong ngân hàng câu hỏi, tuỳ chọn "Cũng hiển thị câu hỏi từ các danh mục phụ" không được sử dụng, do đó các câu hỏi từ các danh mục phụ không được đưa vào kết quả lọc.';
$string['showcategorydescription'] = 'Hiển thị mô tả';
