# SỔ TAY UX/UI — Kho tài liệu & bài học

> Sổ tay của Claude cho dự án **E-Learning Canva Course (EdTech)**.
> Vị trí: `08_UXUI/SoTay/`. Design system nằm ở `08_UXUI/DesignSystem/`. Tài nguyên thương hiệu nằm ở `06_TaiNguyenChung/ThuongHieu/`.
> Nguồn: file `Web-UX-UI-nguon-tham-khao.docx` (21 đường link). Nghiên cứu ngày **2026-12-04**.
> Mỗi khi được yêu cầu làm UX/UI: **đọc lại sổ tay này trước**, sau đó mở link tham khảo phù hợp.

---

## 0. Cách dùng nhanh (Đọc trước tiên)

| Tôi cần… | Mở trang nào |
|---|---|
| Ý tưởng tổng thể, "wow", đẳng cấp giải thưởng | Awwwards, Godly, landing.love |
| Mẫu màn hình/flow thực tế (login, onboarding, dashboard…) | Mobbin, Page Flows, Refero |
| Kiểm tra màn hình có thiếu gì không | **checklist.design** (138 checklist) |
| Lý do tâm lý học đằng sau quyết định thiết kế | **lawsofux.com** (30 định luật) |
| Component có animation sẵn để copy | OriginKit, Lucian UX/UI Prompt |
| CSS animation | Animista (sinh code), FreeFrontend (demo) |
| Minh họa | Storyset |
| Icon | Iconbuddy (2D), 3dicons (3D) |
| Công cụ CSS/màu/ảnh | 10015.io |
| File Figma, UI kit | Figma Community |
| Case study, portfolio | Behance, Dribbble |
| Mẫu cấu trúc một khóa học online | Google Skills — AI Boost Bites |

**Quy trình chuẩn khi làm một giao diện:**
1. **Hiểu mục tiêu.** Ai dùng, họ cần làm gì, thế nào là thành công.
2. **Tra mẫu.** Lấy 5–10 ví dụ thật trên Mobbin/Refero/Page Flows, đúng loại màn hình hoặc flow.
3. **Đối chiếu checklist.design.** Bảo đảm đủ các thành phần bắt buộc.
4. **Áp dụng Laws of UX.** Giảm lựa chọn, nhóm nội dung, làm nổi CTA, tạo cảm giác tiến độ.
5. **Lấy cảm hứng thẩm mỹ.** Xem Awwwards/Godly/landing.love cho bố cục, typography và motion.
6. **Dựng bằng token.** Màu, chữ, khoảng cách, bo góc, đổ bóng; có cả light và dark.
7. **Thêm motion có chủ đích.** Tuân thủ `prefers-reduced-motion`.
8. **Kiểm tra lần cuối.** Accessibility (WCAG AA), responsive, tốc độ, empty/error state.

---

## 1. Danh mục 21 nguồn (đã truy cập)

### 1.1 Cảm hứng & giải thưởng

**Awwwards** — https://www.awwwards.com/
- **Là gì:** giải thưởng web design được giám khảo chấm.
- **Hạng giải:** Honor Mention, Nominee, Site of the Day/Month/Year.
- **Thang chấm, dùng làm tiêu chí tự đánh giá:** Design 40% · Usability 30% · Creativity 20% · Content 10%. Dev Award chấm thêm Semantics/SEO, Animations, Accessibility, Performance, Responsive, Markup.
- **Cách lọc:** theo Category, Technology (WebGL, GSAP, Framer, Webflow…), Collections và **Elements** (thư viện riêng cho Loader, Menu, Gallery, Scroll…). Mỗi site đoạt giải có kèm **bảng màu HEX**.
- **Xu hướng đang thấy (12/2026):**
  - Bảng màu chỉ 2 màu, ví dụ đen `#0E1201` + kem `#FFF0CA` (Casa Momo), hoặc đỏ `#D30000` + đen (Kiss Branding).
  - Loader mang thương hiệu, nối liền sang hero dạng video full màn hình.
  - Kể chuyện bằng cuộn trang (scrollytelling), parallax kiểu "tunnel", tiêu đề hiện dần khi cuộn.
  - Case study cuộn ngang; menu lạ hoặc chạy vô hạn.

**Godly** — https://godly.design/
- **Là gì:** gallery được tuyển chọn, thiên về landing page AI/SaaS.
- **Điểm mạnh:** có tab xem **riêng từng phần trang**: Hero, CTA, Footer, OG Images, Logos. Rất tiện khi cần ý tưởng cho đúng một section.
- **Ví dụ đáng xem:** cofounder.co, gumloop.com, coderabbit.ai, lightspark.com, rerun.io, griffin.com.

**landing.love** — https://www.landing.love/
- **Là gì:** 2.337 website có animation, mỗi site kèm **video quay toàn trang**, nên xem được chuyển động thật.
- **Bộ lọc:** Category, Style, Collection, Platform, Year.
  - Category: Minimal 1.427, Portfolio, 3D, Studio, Agency, Illustration, eCommerce, SaaS, Typography, **Education 52**, Horizontal Scroll…
  - Style: Dark Mode 677, Gradient, Retro, Light Mode.
  - Collection: GSAP 252, WebGL 211, ThreeJS 126.
  - Platform: Webflow, Framer.
- **Gợi ý:** lọc `/categories/education/` để tham khảo site giáo dục. Có "Zero", một app học kỹ năng thiết kế kiểu AI-native.

**Dribbble** — https://dribbble.com/tags/web-animation
- **Là gì:** 2.476 shot gắn tag web animation. Studio nổi bật: Phenomenon Studio, Zajno, Nixtio.
- **Xu hướng:**
  - Dashboard SaaS/logistics tối màu, có chart động.
  - Landing page dùng 3D (sản phẩm hoặc logo 3D xoay).
  - Landing app wellbeing tông ấm, ảnh người thật.
  - Video giải thích cho fintech/crypto.
- **Lưu ý:** Dribbble là ảnh/video concept, nhiều thiết kế chưa từng được xây thật. Dùng để lấy cảm hứng thẩm mỹ, đừng coi là bằng chứng UX tốt.

**Behance** — https://www.behance.net/
- **Là gì:** case study đầy đủ, gồm cả research, persona, wireframe và UI.
- **Tìm "e-learning website":** hơn 10.000 kết quả. Đáng xem: *COGNIX – AI Education Website*, *Bousla – Arabic E-Learning Platform UX/UI Case Study*, *UX بالعربي E-Learning Platform*, *Broadway Learn: Student Dashboard*, *ANORIX – Learning & Career Platform*.
- **Dùng khi:** cần học cách trình bày quá trình thiết kế, và làm mẫu cho đồ án học viên.

### 1.2 Thư viện mẫu màn hình & flow thực tế

**Mobbin** — https://mobbin.com/
- **Quy mô:** hơn 600.000 màn hình và khoảng 150.000 flow của app thật. Chia theo Mobile / Web / Websites.
- **Mỗi platform có 4 nhóm:** App Categories, Flows, Screens, UI Elements. Có Deep Search bằng AI và tìm chữ trong ảnh chụp.
- **Giá:** gói Free bị giới hạn. Pro khoảng $10/tháng nếu trả theo năm. **Sinh viên/giảng viên được giảm 50%.**
- **Lời khuyên của chính Mobbin:** pattern phổ biến chỉ là quy ước, chưa chắc là best practice. Luôn so sánh nhiều ví dụ.

**Page Flows** — https://pageflows.com/
- **Điểm khác biệt:** **video quay lại flow, kèm chú thích từng bước**. Có cả email sản phẩm, ví dụ chuỗi email onboarding.
- **Bộ lọc:** platform iOS / Android / Web / Email, và ngành, trong đó có **Education**. Có Duolingo.
- **Giá:** trả phí, $99/năm. Dùng thử 3 ngày giá $2.95.

**Refero** — https://refero.design/
- **Là gì:** "Design Research for the AI Era". Có **Research mode**: mô tả nhiệm vụ, Refero trả lại phân tích và tài liệu tham chiếu.
- **Cách tổ chức:** Page Types, Flows, UX Patterns, UI Elements, Sites (trong đó có Education). Có thêm mục **Styles** (color role, type scale, spacing, do/don't), Figma plugin và MCP.

**Bộ phân loại dùng chung** (tổng hợp từ 3 trang trên; dùng làm khung khi lên danh sách màn hình):
- **Bắt đầu:** Onboarding, Sign up, Login, Quên/Reset mật khẩu, Xác minh, Xin quyền thông báo.
- **Tài khoản:** Profile, Settings, Đổi tài khoản, Xóa tài khoản.
- **Tiền:** Paywall/Upgrade, Pricing, Hủy gói, Cart, Checkout, Xác nhận đơn, Hoàn tiền.
- **Tác vụ chính:** Search/Filter/Sort, Create/Edit/Delete, Save/Favorite, Share/Invite, Chat/Comment.
- **Phản hồi:** Notifications, **Empty state**, Loading/Skeleton, Error.
- **Dữ liệu:** Dashboard, Analytics/Report.
- **Khác:** Booking, Help/Support, Đồng ý điều khoản.

### 1.3 Nguyên lý & kiểm tra

**Laws of UX** — https://lawsofux.com/ (đầy đủ ở mục 2)

**checklist.design** — https://www.checklist.design/ (chi tiết ở mục 3)
- 138 checklist chia 5 nhóm: Mobile app, Web app, Website, Design system, Flows.
- Mỗi checklist copy được sang Notion/Jira/Google Docs. Có Figma plugin dùng AI để review thiết kế.

### 1.4 Component & animation

**OriginKit** — https://www.originkit.dev/
- **Là gì:** thư viện **873 component có animation** và 92 section (Hero, CTA, Stats, Contact, Testimonials). Component viết cho **Framer/React**, mỗi cái có bảng API props đầy đủ.
- **Tên gọi gợi phong cách:** Glimmer Vale, Glass Icon, Globe, Cursor Ring Field, Gallery Tunnel, Particle Saturn, Fluid Trail, Hover Image Reveal, Light Cables…
- **Giá:** Free 3 lượt copy/ngày, Pro $79/năm, Ultimate $99/năm. Có "Edit with AI" và MCP.
- **Giao diện site:** nền tối, sidebar chia danh mục (Trending, Recently Added, Most Copied), lưới card có preview động và số lượt xem. Phong cách dark UI cao cấp.
- **Học được từ component Hover Image Reveal:** ảnh bám theo con trỏ với chuyển động spring; hàng không được hover bị làm mờ (`#51565A` trên nền `#000`); khung ảnh 300×400, bo 16px, lệch khỏi con trỏ 200px.

**lucianLabs** — https://lucianlabs.dev/en/
- **Là gì:** xưởng cá nhân về công cụ AI. Sản phẩm chính là **Lucian UX/UI Prompt**: 480 UI element, 27 danh mục, light và dark, **miễn phí, giấy phép MIT**, HTML/CSS/JS thuần không dùng thư viện. Cài bằng `npx skills add Seokwoooo/lucian-uxui`.
- **Cấu trúc trang chủ đáng học:** Nav → Hero (H1 + 2 CTA + dòng "works with…") → Marquee nhiều hàng → Dải số liệu → Bento chứa số đo → Tab chi tiết công cụ (sao GitHub, lệnh cài có nút Copy) → Blog có filter chip → Films → CTA tài nguyên → Lời chào cá nhân → Footer có nút chuyển theme.
- **Copywriting:** ngắn, dạng mệnh lệnh ("Describe it. Get a 3D film."), tiêu đề mở đầu bằng con số ("283ms to open one view…"). Dùng **số đo thật làm social proof** thay cho testimonial.
- **Màu light ấm:** `--ux-page:#F4F2EE`, `--ux-surface:#FFFFFF`, `--ux-surface-2:#F5F3EF`. Dark mode tự theo hệ thống, có thể ghi đè bằng `data-theme`.
- **Pattern motion trong gallery** (danh sách tham chiếu tốt):
  - Hero hiện từng tầng; CTA có viền ánh sáng chạy quanh.
  - Tường testimonial 2 hàng chạy ngược chiều.
  - Bento sáng dần từng ô; card nổi lên lần lượt khi cuộn.
  - Card sticky xếp chồng và thu nhỏ; section cuộn ngang khi người dùng cuộn dọc.
  - Tiêu đề hiện bằng mask theo từng dòng; typewriter đổi từ khóa; highlighter quét qua chữ; chữ scramble rồi giải mã.
  - Viền card phát sáng theo con trỏ; nút có lực hút; nền aurora theo con trỏ; dot-grid gợn sóng.
  - Dark toggle lan ra theo hình tròn từ điểm click; footer lộ ra từ dưới nội dung.

**Animista** — https://animista.net/play
- **Là gì:** sinh code CSS keyframes. Giấy phép **FreeBSD, được dùng thương mại**.
- **6 nhóm hiệu ứng:**
  - **Basic:** scale-up/down, rotate, flip, swing, slide, shadow-drop/pop/inset.
  - **Entrances:** scale-in, rotate-in, swirl-in, flip-in, slit-in, slide-in (thêm các biến thể blurred/elliptic), bounce-in, roll-in, tilt-in, swing-in, fade-in, puff-in, flicker-in.
  - **Exits:** các hiệu ứng ngược với entrances.
  - **Text:** tracking-in/out, focus-in, blur-out, flicker, shadow-drop/pop, pop-up.
  - **Attention:** vibrate, flicker, shake, jello, wobble, bounce, pulsate, blink.
  - **Background:** chuyển màu, pan background, Ken Burns.
- **Tùy chỉnh được:** duration, timing function (Quad, Cubic, Quart, Quint, Sine, Expo, Circ, Back), delay, iteration, direction, fill-mode, steps. Xong bấm **Generate code → Copy Class / Copy Keyframes**.

**FreeFrontend CSS Animations** — https://freefrontend.com/css-animations/
- **Nguyên tắc vàng:** chỉ animate `transform` và `opacity` để chạy trên compositor thread.
- **Kỹ thuật hiện đại đáng nhớ:**
  - `animation-timeline: scroll()` và `view()`: animation theo cuộn trang, không cần JS.
  - `@property` (Houdini) để animate gradient hoặc biến CSS.
  - `clip-path: inset()` để reveal ảnh.
  - SVG `stroke-dashoffset` để vẽ dần icon hoặc dấu tick.
  - `mask-composite` cho hiệu ứng glitch.
  - `steps()` cho hiệu ứng typewriter/glitch.
  - Animate `font-variation-settings` của variable font.
  - View Transitions API và `@starting-style`.
- **Demo tiêu biểu:** Scroll-Driven Dock (Jhey), Scroll Driven Text Unscramble, Rounded Inset Clip-Path Image Reveal, Glassmorphic Progress Meters (`oklch` + `@property`), 3D Spinning Typography Cylinder.

### 1.5 Asset & công cụ

| Nguồn | Có gì | Giấy phép (QUAN TRỌNG khi bán khóa học) |
|---|---|---|
| **Storyset** storyset.com | Minh họa 5 style: **Rafiki** (flat, đa dụng), **Bro** (retro), **Amico** (isometric), **Pana** (chi tiết vẽ tay), **Cuate** (tỉ lệ vui nhộn). Đổi màu theo HEX thương hiệu, bật/tắt layer, animate (Fade/Slide/Zoom + loop Floating/Heartbeat…). Xuất SVG, PNG, **HTML (SVG+CSS)**, GIF, MP4 | Bản miễn phí **bắt buộc ghi credit Storyset**. Muốn bỏ credit cần Flaticon Premium. **Không được phân phối lại file gốc** cho học viên |
| **Iconbuddy** iconbuddy.com | Hơn 300.000 icon open-source từ khoảng 200 bộ (Material, Phosphor, Tabler, Lucide, Heroicons…). Có plugin Figma/VS Code/MCP | Mỗi icon **theo giấy phép của bộ gốc**: MIT/Apache thì thoải mái; CC BY thì phải ghi nguồn |
| **3dicons** 3dicons.co | Hơn 200 icon 3D vẽ bằng Blender, nhiều góc nhìn và màu | **CC0: thương mại tự do, không cần ghi nguồn**. An toàn nhất. Riêng ảnh xuất từ editor Pro thì chưa rõ giấy phép |
| **10015.io** | 399 công cụ. CSS: Clip Path, **Glassmorphism**, **Gradient**, **Box Shadow**, Cubic Bezier, Background Pattern, Border Radius, Loader, Switch. Màu: AI Palette, Color Shades, Mixer. SVG Blob/Pattern; Image Color Extractor; Google Fonts Pair Finder | Điều khoản ghi "personal, noncommercial". Code CSS tự sinh ra thì thực tế dùng được, nhưng nên viết lại thành token của mình |
| **Figma Community** figma.com/community | File/UI kit miễn phí. Mẫu e-learning: *E Learning Site* (Shinobi), *Online Course E-Learning Website UI Template* (Praha), *E-Tutor LMS* (Templatecookie), *UI Elements LMS* (Vee), *E-Learning Dashboard* (Nickelfox), *Education & E-Learning Illustrations – DrawKit* | Kiểm tra giấy phép ghi trên từng file (thường là CC BY 4.0) |

### 1.6 Tham khảo cấu trúc khóa học

**Google Skills — AI Boost Bites** — https://www.skills.google/paths/2480
- **Mô hình "Bite":** 43 hoạt động, mỗi video **khoảng 10 phút + 1 thử thách thực hành ngay**. Rất hợp để áp dụng cho khóa Canva.
- **Đặt tên:** mỗi bài là một lợi ích cụ thể, có động từ hành động: "Tame Your Inbox with AI", "Create Docs in Seconds", "Gamify Your Study Guides", "From Napkin Sketch to Functional App".
- **Thiết kế trang Path:**
  - Breadcrumb, sau đó là header card tối màu bo góc lớn, minh họa bằng hình khối.
  - Chip "Path" + tiêu đề + các pill thông tin: người quản lý, số hoạt động, ngày cập nhật.
  - CTA "Sign in or join".
  - Dropdown "Contents" để nhảy tới từng bài; danh sách card có thể chuyển giữa dạng grid và list.
  - Mỗi card ghi thời lượng ("pace · 10 minutes") và mô tả 2–3 câu.
  - Sidebar gồm Home / Catalog / Paths / Credentials / Achievements.

---

## 2. Laws of UX — 30 định luật (tóm tắt để áp dụng)

| # | Định luật | Ý chính | Áp dụng |
|---|---|---|---|
| 1 | Aesthetic-Usability | Đẹp thì được cảm nhận là dễ dùng hơn | Đầu tư thẩm mỹ, nhưng khi test đừng để vẻ đẹp che mất lỗi |
| 2 | Choice Overload | Nhiều lựa chọn quá gây ngợp | Có so sánh song song và gói nổi bật |
| 3 | Chunking | Chia thông tin thành nhóm có nghĩa | Tách module, phân cấp rõ ràng |
| 4 | Cognitive Bias | Lỗi suy luận có hệ thống | Kiểm tra lại các giả định của chính mình |
| 5 | Cognitive Load | Tải tinh thần cần để dùng giao diện | Bỏ yếu tố thừa và gây nhiễu |
| 6 | Doherty Threshold | Phản hồi dưới 400ms thì người dùng giữ được nhịp | Có feedback tức thì, skeleton, progress |
| 7 | Fitts's Law | Thời gian chạm phụ thuộc kích thước và khoảng cách | Nút lớn, đặt gần, cách nhau đủ xa |
| 8 | Flow | Trạng thái đắm chìm | Độ khó vừa sức, phản hồi rõ |
| 9 | Goal-Gradient | Càng gần đích càng có động lực | Thanh tiến độ, tặng sẵn một phần tiến độ |
| 10 | Hick's Law | Thời gian quyết định tăng theo số lựa chọn | Giảm số lựa chọn, gợi ý mặc định, chia bước |
| 11 | Jakob's Law | Người dùng mong site của bạn giống các site khác | Theo quy ước quen thuộc |
| 12 | Common Region | Cùng một vùng có viền thì được hiểu là một nhóm | Dùng card hoặc nền chung |
| 13 | Proximity | Gần nhau thì được hiểu là liên quan | Khoảng cách thể hiện quan hệ |
| 14 | Prägnanz | Mắt người đọc hình theo cách đơn giản nhất | Dùng hình khối đơn giản |
| 15 | Similarity | Giống nhau thì được hiểu là cùng nhóm | Link và nút phải khác hẳn chữ thường |
| 16 | Uniform Connectedness | Được nối với nhau thì được hiểu là liên quan | Dùng đường nối, khung, mũi tên |
| 17 | Mental Model | Người dùng mang sẵn hình dung về cách hệ thống hoạt động | Nghiên cứu người dùng, khớp với kỳ vọng |
| 18 | Miller's Law | Trí nhớ ngắn hạn giữ khoảng 7±2 mục | Chia nhóm nội dung, không giới hạn máy móc |
| 19 | Occam's Razor | Chọn phương án ít giả định nhất | Bỏ bớt đến khi không bỏ được nữa |
| 20 | Paradox of Active User | Người dùng không đọc hướng dẫn | Đặt trợ giúp ngay trong ngữ cảnh (tooltip) |
| 21 | Pareto | 80% hiệu quả đến từ 20% nguyên nhân | Ưu tiên tính năng dùng nhiều nhất |
| 22 | Parkinson's Law | Việc kéo dài cho tới khi hết thời gian | Autofill, rút ngắn tác vụ |
| 23 | Peak-End | Người dùng nhớ đỉnh cảm xúc và đoạn kết | Có khoảnh khắc vui ở cuối (hoàn thành bài, nhận badge) |
| 24 | Postel's Law | Dễ dãi khi nhận đầu vào, chặt chẽ khi trả kết quả | Chấp nhận nhiều định dạng nhập |
| 25 | Selective Attention | Người dùng chỉ chú ý thứ liên quan mục tiêu | Tránh nội dung trông giống quảng cáo |
| 26 | Serial Position | Mục đầu và cuối được nhớ nhiều nhất | Đặt mục quan trọng ở hai đầu nav |
| 27 | Tesler's Law | Độ phức tạp không biến mất, chỉ chuyển chỗ | Hệ thống gánh độ phức tạp thay người dùng |
| 28 | Von Restorff | Thứ khác biệt thì được nhớ | Làm nổi CTA, nhưng tiết chế |
| 29 | Working Memory | Giữ 4–7 mục trong khoảng 20–30 giây | Ưu tiên nhận diện hơn nhớ lại; dùng breadcrumb |
| 30 | Zeigarnik | Việc dang dở được nhớ lâu hơn | Có "Tiếp tục học", hiển thị % hoàn thành |

**Áp dụng cho e-learning:**
- Goal-Gradient + Zeigarnik: có progress bar và nút "Tiếp tục bài đang học".
- Peak-End: màn hình chúc mừng khi hoàn thành module, kèm badge.
- Chunking + Miller: bài học 5–10 phút.
- Hick: mỗi bài chỉ có 1 CTA chính.

---

## 3. checklist.design — Các checklist cốt lõi

**Landing Page (8 mục):**
- Headline rõ giá trị, viết cho người hoài nghi chỉ có 3 giây để quyết định.
- Subheadline bổ sung ngữ cảnh.
- Hero visual: screenshot hoặc video sản phẩm hiệu quả hơn minh họa trừu tượng.
- **Một CTA chính duy nhất**, vì nhiều CTA làm giảm chuyển đổi.
- Social proof ngay dưới màn hình đầu.
- Lợi ích tập trung vào kết quả, không liệt kê tính năng.
- Xử lý phản đối (giá, độ khó, cam kết); FAQ là định dạng tốt nhất cho việc này.
- Lặp lại CTA ở cuối trang.

**Login (10):**
- Logo, tiêu đề.
- Định danh: email, username hoặc số điện thoại.
- Mật khẩu có nút hiện/ẩn; link quên mật khẩu đặt **gần ô mật khẩu**.
- Link sang Sign up; đăng nhập bằng bên thứ ba (Google…).
- Tùy chọn thêm: testimonial, bài blog, giới thiệu tính năng mới.

**Sign Up (11):**
- Logo, tiêu đề, mô tả lợi ích khi tạo tài khoản.
- Định danh bằng email.
- Mật khẩu có thanh đo độ mạnh, nêu yêu cầu và có nút hiện/ẩn.
- Link sang Login; đăng ký bằng bên thứ ba.
- Số người đang dùng (tạo FOMO); testimonial; bài blog.
- Nếu có trả phí: nói rõ thời gian dùng thử và thời điểm bị tính tiền.

**Onboarding Web App (6):**
- Chỉ báo tiến độ; **3–5 bước là an toàn**.
- Lời chào.
- Thiết lập tài khoản ở mức tối thiểu, hoãn các trường chưa cần.
- Giới thiệu tính năng, có nút Skip.
- Gợi ý hành động đầu tiên, dẫn nhanh nhất tới giá trị.
- Xác nhận hoàn tất.

**Pricing (7):**
- Các gói, tính năng từng gói.
- Đường dùng miễn phí hoặc dùng thử, nêu rõ thời hạn.
- Chính sách hoàn tiền.
- **Gói được đề xuất làm nổi bật.**
- Logo cổng thanh toán uy tín.
- Chọn tháng/năm, gói năm có giảm giá.

**Dashboard (7):**
- Tóm tắt những gì thay đổi kể từ lần vào trước.
- Chỉ số chính kèm khoảng thời gian.
- Hoạt động gần đây, giúp quay lại làm tiếp.
- Mục cần xử lý, tiết chế để tránh "alert fatigue".
- Thao tác nhanh.
- **Empty state**: dashboard trống là lý do hàng đầu khiến người dùng mới bỏ đi.
- Cho phép tùy chỉnh widget.

**Empty State (6):**
- Minh họa phù hợp ngữ cảnh.
- Tiêu đề rõ ràng: "Chưa có dự án nào", không phải "Trống".
- Mô tả ngắn.
- CTA tạo ngay mục đầu tiên.
- Phân biệt *zero state* với *không có kết quả* (trường hợp sau phải có nút reset bộ lọc).
- Có biến thể riêng cho lỗi tải dữ liệu.

**Button (5):**
- Kiểu cơ bản: fill, outline hoặc underline.
- Hình dạng: padding, viền, bo góc, bóng.
- Biến thể primary/secondary.
- Chữ trên nút nói rõ điều sẽ xảy ra.
- Đủ trạng thái: hover, focus, disabled.

**Input Field (6):**
- Chữ đọc được trên mọi thiết bị.
- Label không viết hoa toàn bộ.
- Placeholder nhạt hơn hẳn chữ đã nhập.
- Đúng kiểu dữ liệu, ví dụ ô số điện thoại chỉ nhận số.
- Có icon nếu form dài.
- Có hint.

**Accessibility (8):**
- Mục tiêu WCAG **AA**.
- Độ tương phản **4.5:1** cho chữ thường, **3:1** cho chữ lớn và thành phần UI.
- Focus ring rõ ràng.
- Điều hướng bàn phím: mũi tên, Enter/Space, Esc.
- ARIA đầy đủ.
- Test với VoiceOver và NVDA.
- Ghi chú accessibility ngay trong file thiết kế.
- Đưa vào quy trình review.

**Danh sách đầy đủ** (URL dạng `checklist.design/<nhóm>/<tên>`):
- **website:** landing-page, pricing, login, sign-up, about, faq, 404, footer, contact-us, blog, blog-post, testimonials, compare-page, event-page, coming-soon, waitlist, legal-privacy…
- **web-app:** onboarding, dashboard, empty-state, settings, notifications, billing, upgrade, checkout, multi-step-form, data-table, analytics, help-center, comments, search-results, feedback…
- **mobile:** onboarding, paywall, login, sign-up, checkout, tab-bar-navigation, push-notification-opt-in, splash-screen…
- **design-system:** typography, tokens, color-system, spacing-and-grid, accessibility, button, input-field, card, modal, toast, tabs, stepper, skeleton, badge, avatar, tooltip, dropdown-menu, table, carousel…
- **flows:** resetting-password, submitting-a-form, showing-input-error, making-a-payment, canceling-subscription, verifying-account, uploading-media…

---

## 4. Motion — Hướng dẫn thực hành

- **Thời lượng:**
  - Micro-interaction (hover, nhấn, toggle): 100–200ms.
  - Phần tử nhỏ xuất hiện: 200–300ms; khi biến mất nhanh hơn khoảng 20–30%.
  - Modal, panel, chuyển trang: 300–500ms.
  - Chuyển động nền lặp: 3–6 giây.
  - Stagger danh sách: 30–80ms mỗi mục, có giới hạn tổng thời gian.
- **Easing:**
  - Vào màn hình dùng ease-out, ví dụ `cubic-bezier(0.22, 1, 0.36, 1)`.
  - Ra khỏi màn hình dùng ease-in.
  - Di chuyển trong màn hình dùng ease-in-out.
  - Spring/overshoot chỉ dành cho điểm nhấn vui.
  - `linear` chỉ cho loader hoặc chuyển động xoay.
- **Chọn hiệu ứng theo mục đích:**
  - Fade/slide: nội dung xuất hiện.
  - Scale/bounce: xác nhận hoặc thu hút chú ý, dùng tiết kiệm.
  - clip-path/mask: reveal hero và tiêu đề.
  - stroke-dashoffset: vẽ icon hoặc dấu tick.
  - Scroll-driven: các đoạn kể chuyện.
- **Hiệu năng:** chỉ animate `transform`, `opacity` (thêm `clip-path`, `filter` khi thật cần). Không animate `width`/`height`/`top`.
- **Accessibility:**
  - Luôn có `@media (prefers-reduced-motion: reduce)`, thay bằng fade hoặc tắt hẳn.
  - Không nhấp nháy quá 3 lần mỗi giây.
  - Không đặt chuyển động lặp vô hạn cạnh vùng chữ cần đọc.

```css
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { animation-duration: .01ms !important;
    animation-iteration-count: 1 !important; transition-duration: .01ms !important;
    scroll-behavior: auto !important; }
}
```

---

## 5. Công thức để đạt độ hoàn thiện cao (rút ra từ các site mẫu)

1. **Bảng màu kỷ luật:** 1 màu nền, 1 màu chữ, 1 accent. Mọi màu định nghĩa thành token, có cả light và dark.
2. **Typography là nhân vật chính:** tiêu đề rất lớn (clamp 40–96px), line-height chặt (1.0–1.1), letter-spacing âm nhẹ. Body 16–18px, line-height 1.5–1.7.
3. **Khoảng trắng hào phóng:** dùng thang spacing 4/8 (8, 16, 24, 32, 48, 64, 96, 128). Padding mỗi section từ 96px trở lên trên desktop.
4. **Bố cục bento:** lưới card nhiều kích thước, mỗi card nói một ý và có một con số nổi bật.
5. **Social proof bằng con số thật:** "1.200 học viên", "4.9/5", "48 bài học".
6. **Motion có chủ đích:**
   - Tiêu đề hiện theo dòng khi vào màn hình.
   - Card nổi lên lần lượt khi cuộn (stagger).
   - Marquee logo/testimonial.
   - Viền card phát sáng theo con trỏ; nút có lực hút nhẹ.
7. **Chi tiết vi mô:** đủ trạng thái hover/focus/active/disabled, skeleton khi tải, empty state có minh họa, toast phản hồi.
8. **Mỗi section một nhiệm vụ, mỗi trang một CTA chính.**
9. **Hoàn thiện từ gốc:** favicon, OG image, trang 404 cũng được thiết kế cẩn thận.
10. **Tự chấm theo Awwwards:** Design 40 / Usability 30 / Creativity 20 / Content 10. Sau đó chạy thêm checklist accessibility.

**Bộ khung landing page chuẩn:**
Nav → Hero (eyebrow + H1 + sub + CTA chính + CTA phụ + visual) → Logo/số liệu → Vấn đề → Giải pháp/Lợi ích (bento) → Cách hoạt động (3 bước) → Showcase/Demo → Testimonial → Pricing → FAQ → CTA cuối → Footer

---

## 6. Ghi chú riêng cho khóa học Canva (EdTech)

**Thương hiệu hiện có** (thư mục `06_TaiNguyenChung/ThuongHieu/`):
- Logo là mũ tốt nghiệp ghép chữ "E" và "TECH", tô **gradient 45° 5 màu**.
- Linh vật **Chibi Frog Wizard**: ếch xanh lá mặc áo choàng tím viền vàng; trên áo có ghim logo.

**✅ BẢNG MÀU CHÍNH THỨC v2 — chốt 2026-12-04 theo yêu cầu: "xanh Canva + trắng" (sáng), kèm chế độ tối**
- File token: [`edtech-tokens.css`](../DesignSystem/edtech-tokens.css). Trang trình bày (**bản 3**, concept "Bàn làm việc Canva"): [`bang-mau-edtech.html`](../DesignSystem/bang-mau-edtech.html); thêm `?theme=dark` để mở thẳng bản tối. Có thêm `--gradient-deep` (gradient đậm, dùng làm nền có chữ trắng).
- **Nguồn màu:** đo trực tiếp trên canva.com (12/2026). Teal `#00C4CC`, xanh tím `#5A32FA`, tím `#7D2AE8`, tím nút `#8B3DFF`, chữ `#0F1015`, nền `#F6F7F8`, font Canva Sans, nút bo 10–12px.
- **Màu chính:**
  - Teal `#00C4CC` là màu chủ đạo.
  - Trắng `#FFFFFF` dùng cho bề mặt (card, panel), Paper `#F5F7F8` cho nền trang.
  - Violet `#5A32FA` là màu phụ.
  - Ruby `#D50D38` lấy từ logo EdTech, dùng làm điểm nóng và rất ít.
  - Chữ dùng Ink `#0F1720`.
- **Chế độ tối:**
  - Nền Night `#0A0F1C`, bề mặt `#111827`, lớp trên `#1A2333`.
  - Chữ `#EAF0F5`, chữ phụ `#93A3B5`.
  - Teal giữ nguyên; chữ teal dùng teal-300 `#75DFE3`, chữ violet dùng `#A79BFF`, ruby dùng `#FF5C7A`.
- **Gradient:**
  - Bản sáng `120° #00C4CC → #2B7FF0 → #5A32FA`: chỉ cho chữ gradient, thanh tiến độ, viền.
  - Bản đậm `#007178 → #2459D6 → #4022BB`: dùng làm nền có chữ trắng.
- **Quy tắc bắt buộc** (đã đo; cả 24 cặp vai trò đều đạt AA):
  - Nút teal luôn dùng **chữ tối** `#0A0F1C` (8.9:1). Chữ trắng trên teal chỉ đạt 2.15:1, nên cấm.
  - Chữ hoặc link teal trên nền sáng dùng teal-800 `#007178` (5.78:1).
  - Focus ring ở chế độ sáng dùng violet (teal trên nền trắng chỉ đạt 2.15:1); ở chế độ tối dùng teal-300.
  - Nút violet ở chế độ tối vẫn là violet-500 (violet-400 với chữ trắng chỉ đạt 4.27:1).
- **Lý do phản biện** (đã giải thích với người dùng):
  1. Teal không mang được chữ trắng.
  2. Gần Canva nhưng không sao chép Canva: không dùng tím nút `#8B3DFF` và gradient của họ, giữ ruby từ logo làm dấu ấn riêng.
  3. Trắng tinh khắp nơi làm giao diện phẳng; nên dùng nền Paper và card trắng.
  4. Chế độ tối không phải là đảo màu: không dùng đen `#000`, thể hiện độ cao bằng nền sáng dần.
- Bảng màu v1 (gradient ruby→cyan của logo làm chủ đạo) **đã bị người dùng từ chối**. Logo vẫn giữ nguyên gradient của nó; bảng màu giao diện là v2.
- Linh vật ếch phù thủy vẫn dùng cho empty state, badge và màn hình chúc mừng. Màu xanh lá/vàng của linh vật chỉ dùng trong chính hình linh vật.

**Áp dụng mô hình "Bite" của Google Skills:**
- Mỗi bài Canva gồm video 5–10 phút và 1 thử thách thiết kế.
- Đặt tên bài theo kết quả đạt được, ví dụ "Thiết kế poster sự kiện trong 10 phút".

**Các màn hình cần cho nền tảng khóa học** (đối chiếu checklist tương ứng):
- Landing khóa học (landing-page, pricing, faq, testimonials).
- Đăng ký / đăng nhập (sign-up, login).
- Onboarding 3–5 bước: mục tiêu học, trình độ Canva, sau đó gợi ý lộ trình.
- Dashboard học viên: "Tiếp tục học", % tiến độ, deadline, badge.
- Trang bài học: video, tài liệu, template Canva, nộp bài.
- Trang nộp bài và feedback (multi-step-form, comments).
- Showcase sản phẩm học viên (gallery kiểu Dribbble).
- Chứng chỉ, trang hoàn thành khóa (Peak-End).

**Asset an toàn bản quyền:**
- Icon 3D cho badge lấy từ 3dicons (CC0).
- Icon UI dùng một bộ MIT duy nhất (Phosphor, Tabler hoặc Lucide).
- Minh họa từ Storyset phải ghi credit, chọn một style cố định (khuyên dùng Rafiki) và đổi màu sang teal thương hiệu `#00C4CC`.
- Lập trang "Credits & Licenses".

**Gamification:**
- Progress ring theo từng module.
- Streak học tập; huy hiệu mang hình ếch phù thủy theo cấp độ (Tập sự → Pháp sư → Đại pháp sư).
- Confetti hoặc sparkle khi hoàn thành.

**Moodle:**
- Phần lớn nội dung trên có thể đưa vào Moodle qua theme (Moove/Boost), Label/Page bằng HTML tùy chỉnh, H5P, cùng Badges và Custom certificate.

---

## 6b. Bài học THỊ GIÁC (chụp màn hình thật 1440px, 2026-12-04)

> Lượt đầu tôi chỉ đọc chữ của các site, nên sản phẩm đầu tiên (bảng màu v1) bị chê là thô. Từ nay, trước khi thiết kế, **phải chụp và nhìn** site mẫu. Cách chụp: Chrome headless `--screenshot --window-size=1440,3000`, mỗi trang một `--user-data-dir` riêng. Lưu ý Chrome headless không thu được cửa sổ hẹp hơn khoảng 500px; muốn test mobile thì dùng preset mobile của pane trình duyệt.

- **Lightspark** (sáng):
  - Nền trắng ngà, chữ gần đen, headline chữ thường cỡ vừa, nút đen nhỏ.
  - Hero là **ảnh điện thoại thật** đặt trên nền vải mờ nhiều màu.
  - Dải logo khách hàng màu xám; cột số liệu lớn chữ mảnh, có nhãn nhỏ "01…04" và đường kẻ dọc mảnh.
- **Gumloop** (sáng):
  - Headline căn trái, nút đen bo vừa.
  - Hero là **ảnh chụp giao diện sản phẩm thật** (sidebar, chart, danh sách), xếp chồng cửa sổ.
  - Số liệu "1B+ / 346K+" chữ mảnh cỡ cực lớn; lưới logo trong các ô xám nhạt.
- **lucianLabs** (tối ấm):
  - Headline rất to, đậm, letter-spacing âm mạnh; nửa sau headline đổi màu nhạt hơn.
  - Một nút pill cam + một nút ghost pill.
  - Glow tỏa từ dưới hero; icon app dạng kính bóng có gradient; lưới card nghiêng phối cảnh mờ dần ở nền; bộ đếm số chạy từ 0.
- **Cofounder:** hero là tranh pixel-art full màn hình, nav kiểu glass pill, headline nhỏ căn trái, toast "Task completed" nổi trên tranh.
- **Canva:**
  - Hero gradient tím → teal → xanh nhạt, headline chữ thường rất to màu trắng, một nút trắng.
  - Sticker 3D nổi lơ lửng; card tính năng nhiều màu gradient bo lớn.
- **Mẫu số chung của site đẹp:**
  - Rất ít màu.
  - Ảnh giao diện thật làm nhân vật chính.
  - Chữ lớn với letter-spacing âm; khoảng trắng 96–128px giữa các section.
  - Nhãn nhỏ dạng mono ("01 — …"); số liệu to.
  - Viền 1px nhạt thay cho bóng đổ nặng.
  - Mọi chi tiết vi mô đều được chăm chút.
- **Công thức đã áp dụng thành công trong `bang-mau-edtech.html`:**
  - Nav kính, chuyển đổi theme bằng View Transition hình tròn.
  - Hero: headline lộ dần từng dòng, nền aurora và lưới chấm.
  - Mockup dashboard LMS thật (nghiêng 3D rồi dựng thẳng), có thẻ nổi.
  - Dải số liệu có bộ đếm; bento màu bấm vào là sao chép.
  - Thang sắc độ; bảng tương phản tính trực tiếp trong trang.
  - Card phản biện có ví dụ đúng/sai; khối code và CTA.

---

## 6c. Chống "mùi AI" trong thiết kế (bài học 2026-12-04, sau khi người dùng chê bản v2 "lộ AI")

**Dấu hiệu "AI làm"** (bản v2 dính gần hết; tránh dùng chúng cùng lúc, và không dùng khi không có lý do):
- Bố cục và nền:
  - Hero căn giữa + **chữ gradient** + **nhãn viên thuốc có chấm nhấp nháy** phía trên.
  - Nền **aurora mờ** (blob blur) + **lưới chấm** có mask.
  - Bento bo góc 24–28px đều tăm tắp; mọi nút đều hình viên thuốc.
- Nội dung trang trí:
  - Hàng dấu ✓ dưới CTA ("Không cần thẻ · Miễn phí…").
  - **Bộ đếm số chạy từ 0** cho các con số vô nghĩa.
  - Nhãn mono "01 — …" ở mọi section; slogan cụt kiểu "Không đoán. Đo.".
  - Thẻ glassmorphism nổi lơ lửng không liên quan tới nội dung.
- Kiểu chữ và câu chữ:
  - Font mặc định (Inter / Be Vietnam Pro) cho mọi thứ.
  - Câu chữ chung chung, không có giọng người.

**Cách làm cho "giống người làm"** (học từ Patricia Faure, Linear, Cofounder, Kiss Branding):
1. **Một ý tưởng nghệ thuật riêng** và mọi chi tiết phục vụ nó. EdTech dùng concept "Bàn làm việc Canva":
   - Mỗi section là một "Trang N" có nhãn giống Canva.
   - Khung chọn tím có chấm kéo và nhãn font.
   - Con trỏ cộng tác có tên (Cô Lan, Minh), thanh công cụ màu, thẻ màu sơn đặt nghiêng.
2. **Tài sản thật mà AI không tự sinh ra được:** linh vật ếch phù thủy, cắt thành sticker viền trắng nằm trong `06_TaiNguyenChung/ThuongHieu/LinhVat/Sticker/frog-*.png`, gồm 8 tư thế: hero, magnifier, letter, megaphone, wave, book, cheer, back.
3. **Chữ: CHỈ MỘT HỌ FONT Be Vietnam Pro** (chốt 2026-12-04; người dùng không thích font viết tay).
   - **Lý do 1:** khóa dạy "tối đa 2 font", nên hệ thống của chính khóa phải làm gương. Trước đó đã lỡ dùng 4 font: Bricolage, Be Vietnam Pro, Patrick Hand, Playfair.
   - **Lý do 2:** font làm cho tiếng Việt, đồng bộ với slide và video trong Canva, và chỉ phải tải một font.
   - **Phân cấp bằng độ đậm:** 800 cho tiêu đề lớn (letter-spacing −0.04em), 700 cho tiêu đề thẻ, 600 cho nhãn, nút và eyebrow (15px, màu brand-text, không xoay), 400–500 cho thân bài. Token nằm trong `edtech-tokens.css`.
   - **Không dùng font viết tay.** "Chất người" đến từ sticker ếch, con trỏ cộng tác, mũi tên vẽ bằng SVG và giọng văn.
4. **Bo góc theo đúng công cụ:** khung trang 6px, nút 10px (giống Canva), không dùng nút viên thuốc.
5. **Chất liệu:** lớp nhiễu hạt (grain) opacity khoảng 0.05, lưới ô 24px mờ như canvas.
6. **Giọng người:** ghi chú viết tay, đùa nhẹ ("ruby chỉ là gia vị thôi", "Hết trang rồi. Ếch đi ngủ đây.").
7. **Hiệu ứng phải có lý do:**
   - Đổi màu chủ đạo trực tiếp trên mockup, kèm đo tương phản ngay.
   - Quạt thẻ màu xòe ra; thẻ đứng thẳng lên khi rê chuột; dấu "đã chép!".
   - Sticker "dán" vào khi cuộn tới, lắc khi bấm.
   - Nét mũi tên và bút dạ tự vẽ; khung chọn hiện ra sau tiêu đề; con trỏ đi quanh; đổi theme bằng hình tròn lan ra.
   - Mọi hiệu ứng đều tắt khi người dùng bật giảm chuyển động.

**Kỹ thuật cắt sticker** (không có scipy):
- Tờ sticker có alpha sạch thì cắt theo góc phần tư.
- Ếch chạm sang vùng của ếch bên cạnh thì cắt vùng rộng, gán nhãn mảng liền khối bằng BFS trên ảnh thu nhỏ một nửa, rồi bỏ mảnh nào chạm mép.
- Ảnh nền trắng thì chỉ xóa vùng trắng **nối với mép ảnh**, để không xóa mất bụng trắng của ếch.
- Viền sticker: `MaxFilter` lên alpha, tô trắng, đặt nằm dưới hình gốc.

---

## 6d. Bộ tài nguyên chung C05 (2026-12-04)

Toàn bộ nằm trong `06_TaiNguyenChung/`. Đọc `06_TaiNguyenChung/README.md` trước khi dùng.

**Template slide:** `06_TaiNguyenChung/TemplateSlide/Chung_TemplateSlide_v1.pptx`, sinh bằng `09_CongNghe/tools/build_slide_template.py` (python-pptx).
- Gồm 12 kiểu slide theo khung 4C: Bìa, Kết nối, Trước/Sau, Chuyển đoạn (nền tối, có mục lục), Nguyên tắc, Nên/Không nên, Các bước, Ảnh chụp toàn khung, Phím tắt, Kiểm tra nhanh, Lỗi thường gặp, Kết luận.
- Có thêm 1 trang hướng dẫn cho nhóm.
- Quy ước video:
  - Chừa trống 180px ở đáy cho phụ đề và thanh điều khiển trình phát.
  - Chữ thân bài tối thiểu 34px trên khung 1920px.
  - Có thanh 4C ở đầu mỗi slide.
  - Vòng tím đánh dấu nút đang bấm.

**Thumbnail, intro, outro:** sinh bằng `09_CongNghe/tools/render.js`.
- Dùng Chrome điều khiển qua DevTools Protocol, viết bằng WebSocket có sẵn trong Node 24, không cần npm.
- Tua animation CSS bằng `document.getAnimations()` + `currentTime`, chụp từng khung hình rồi ghép bằng ffmpeg.
- Thiết kế đồ họa nằm trong `09_CongNghe/tools/video_frame.html`. Danh sách bài lấy từ `09_CongNghe/tools/lessons.json`.

**Chứng nhận:** `09_CongNghe/tools/certificate.html`, xuất ra PDF A4 bằng `chrome --print-to-pdf`.
- Dùng nhận diện CLB: gradient logo và họa tiết đường sóng lấy từ template cũ của CLB.
- Các trường `{{...}}` để luồng C07 tự điền.

**Giới hạn kỹ thuật đã gặp:**
- Công cụ tải lên của Canva **không nhận PPTX**. PDF thì tải lên được nhưng **không tự thành thiết kế chỉnh sửa được**. Vì vậy người dùng phải tự kéo file PPTX vào Canva.
- Máy không có LibreOffice. Muốn xem trước PPTX thì xuất ảnh qua PowerPoint bằng COM (`Slide.Export`).
- Máy chưa cài font Be Vietnam Pro, nên ảnh xem trước từ PowerPoint dùng font thay thế. Chỉ dùng được để soát bố cục, không đo được chữ có tràn hay không.
- Lệnh `rm` có wildcard sẽ bị chặn. Khi render lại thì để file mới ghi đè, không cần xóa trước.

---

## 6e. Landing khoá học, bản demo (2026-12-04)

`09_CongNghe/landing/` gồm `index.html` và `dang-ky.html`.

**Quyết định:**
- Khóa coi như miễn phí, trang không nhắc đến tiền.
- Không bịa lời khen của học viên. Bằng chứng dùng thay: bảng tiêu chí, mẫu chứng nhận, bảng so sánh với các cách học khác.
- Hiệu ứng chính là **thanh kéo so sánh poster trước và sau**. Lý do: tài liệu phân tích khách hàng ghi rõ "thấy ngay sản phẩm trước và sau" là yếu tố khiến họ đăng ký.

**Kỹ thuật:**
- Thanh so sánh dùng hai lớp poster chồng nhau. Lớp trên cắt bằng `clip-path: inset(0 0 0 var(--pos))`.
- Phía trên là một `<input type=range>` trong suốt, nhờ vậy dùng được cả bàn phím lẫn cảm ứng.
- Khi vừa tải trang, thanh tự kéo qua lại một lần để gợi ý người xem. Hiệu ứng này tắt khi người dùng bật giảm chuyển động.
- Poster trong khung dùng **container query units (`cqw`)** để chữ co giãn theo khung.
- Poster "trước" cố tình mắc lỗi: nhiều font, căn giữa toàn bộ, chữ chìm vào nền, nhiều chữ.

**Kiểm tra:**
- `09_CongNghe/tools/shot.js` chụp màn hình ở đúng bề rộng điện thoại (375px). Chrome chạy ngầm bình thường không thu cửa sổ nhỏ hơn khoảng 500px được.
- Pane trình duyệt mở `file://` thành ảnh chụp tĩnh, không tải CSS và ảnh. Đừng dùng pane để soát trang cục bộ.

---

## 7. Nhật ký truy cập (2026-12-04)

- ✅ Đọc đầy đủ: lawsofux (30 trang), checklist.design (trang chủ + 10 checklist), Mobbin, Page Flows, Refero, Awwwards, Godly, landing.love, OriginKit (trang chủ, pricing, sections, 1 component), lucianLabs, Animista (5 nhóm), FreeFrontend (một phần), Storyset, Iconbuddy, 3dicons, 10015.io, Google Skills (đủ 43 bài), Dribbble (danh sách shot), Behance (kết quả tìm e-learning), Figma Community (kết quả tìm e-learning).
- ⚠️ Hạn chế: Dribbble và Behance chỉ đọc được tiêu đề và danh sách, không xem được hình ảnh chi tiết. FreeFrontend chỉ đọc được khoảng 60% trang chính. Refero chỉ xem trang chủ (nội dung chi tiết cần đăng nhập).
- ✅ Bổ sung 2026-12-04 (lượt 2): đo màu canva.com bằng script; chụp và xem ảnh 1440px của Lightspark, Gumloop, lucianLabs, Cofounder, Godly (canva.com/education bị Cloudflare chặn khi chụp headless).
- 🔁 Cần cập nhật định kỳ: giá các gói và xu hướng Site of the Day thay đổi liên tục.

## 6f. Áp concept "Bàn làm việc Canva" vào Moodle (2026-12-06)

- Nền toàn site là **mặt bàn** `#E8F2F4` (xanh Canva rất nhạt) + lưới ô 24px `rgba(0,113,120,.075)`. Bản tối: `#100F3E` + lưới trắng 4%.
- Nội dung chính đặt trên **"trang" trắng** viền 1px `#D3E3E7`, bo 12px, bóng rất nhẹ (trang hoạt động, trang một phần, trang chủ, báo cáo, quản trị).
  Không áp cho trang khoá (đã có thẻ từng phần / ếch Tếch), bảng điều khiển (đã là khối) và các trang riêng `local/edtech`.
- Thanh trên trắng + **vạch gradient EdTech 3px** ở mép trên (gradient chỉ dùng cho viền, đúng quy tắc §6).
- Bỏ nền "vệt màu + lưới chấm" của bản trước: đó là dấu hiệu AI ở §6c.
- Trang chủ Moodle: danh sách khoá thành lưới thẻ (ảnh 16:9, tên, mô tả 3 dòng); ẩn danh sách giáo viên dài; khoá chưa có ảnh dùng ếch cầm kính lúp trên nền lưới.
- Bẫy Moodle: `.d-flex` của Bootstrap có `!important`; CSS theme sau khi xoá cache phục vụ bản cũ vài giây (tải lại lần 2 mới thấy).

## 6g. Mẫu Gendemy (gendemyedu.com) — số đo thật, 2026-12-06

Người dùng chọn Gendemy làm mẫu: một **nền tảng chứa khoá học**, không phải trang một khoá. Đo bằng JS trên trang đã đăng nhập (/courses, /course/<id>, /course/<id>/learn, /performance).

- **Khung:** thanh biểu tượng 80px nền trắng · cột danh mục 256px nền `#F9FAFB` viền phải 1px `#E5E7EB` (ô tìm 37px bo 8px; mục 40px bo 12px, chữ 13px/500 `#4B5563`, mục chọn nền xám nhạt) · nội dung nền `#F9FAFB` 50%, đệm 32px.
- **Màu:** chữ/nút chính navy `#18186B`; nhấn xanh `#3E7EFF`; xanh ngọc `#61D2E5` cho thanh tiến độ; nhãn chủ đề nền `#DCE8FF` chữ navy bo 6px 12px/700. Nền gần trắng, **màu đến từ banner/ảnh bìa/linh vật**, không từ hoa văn nền.
- **Thẻ:** trắng, viền 1px `#F3F4F6`, bo 12px (thẻ khoá) – 16px (khối thông tin) – 24px (banner), bóng `0 1px 2px rgba(0,0,0,.05)`; banner có bóng `0 10px 15px rgba(0,0,0,.1)`.
- **Chữ:** Poppins (họ dùng FzPoppins). H1 trang khoá 30px/900; tiêu đề mục 16–18px/700–900 navy; tên thẻ khoá 15px/700 cắt 2 dòng; chip 12px/700.
- **Nút:** chính navy, chữ trắng 12px/700, bo 8px, cao 34px; chip lọc bo tròn viền xám.
- **Danh mục khoá (/courses):** banner bo 24px (ảnh minh hoạ + linh vật, ô tìm khoá trong banner) → hàng chip "Chủ đề" → "Đang học" (thẻ có ảnh bìa + thanh Tiến độ %) → "Khoá học của tôi" + lọc/sắp xếp → "Khám phá khoá học cộng đồng".
- **Chi tiết khoá:** breadcrumb → H1 → mô tả → nhãn chủ đề → giảng viên (ảnh tròn) → nút "Vào khoá học" → ảnh bìa bo 16px → thẻ Học phí/đánh giá → thẻ lưới 2×2 (Học viên, Số học phần, Thời gian dự kiến, Trạng thái; icon trong vòng tròn nhạt) → "Nội dung khoá học": mỗi phần là thẻ bo 16px, dải đầu phần + số mục, mỗi mục có ảnh nhỏ, tên đậm, chấm màu + loại (Video/SCORM/Thẻ ghi nhớ/Bộ câu hỏi), thời lượng bên phải.
- **Trang học (/learn):** ẩn khung chung; cột trái 320px trắng: logo + nút đóng, thẻ mô tả ngắn, danh sách mục (cao 73px, icon 32px bo 8px nền nhạt theo loại, tên 13–14px/700, dòng phụ "Đang mở · Không giới hạn", viền dưới 1px), **đầu phần nền navy chữ trắng viền dưới 2px `#3E7EFF`, dính trên khi cuộn**, mục đang học nền `rgba(62,126,255,.05)`; đáy cột: "Tiến độ hoàn thành 2%" + thanh. Trên cùng: tên khoá + **tab nhóm Nội dung · Đánh giá · Kết quả** (nền xám bo 8px, tab chọn trắng) + **thanh tiến độ 4px `#61D2E5`** dưới thanh trên.
- **Kết quả:** vòng % + "Đã học 1/41 mục", lưới huy hiệu 4 cột (chưa đạt: xám + ổ khoá + "CHƯA ĐẠT"), "Kết quả chi tiết" từng mục với thanh %.
- **Hiệu suất (/performance):** thẻ "Chuỗi học tập" nền cam nhạt, 7 ngọn lửa, gợi ý cách giữ chuỗi; lịch 2 tháng dạng ô; mục tiêu hôm nay; danh hiệu + XP; lịch sử XP.

**Cách áp cho khoá Canva:** học bố cục và nhịp, giữ màu EdTech (navy của Gendemy → mực tối/tím EdTech; xanh `#3E7EFF` → teal Canva), giữ Nunito và ếch Tếch. Không chép logo, linh vật, ảnh của Gendemy.

## 6h. Giao diện v3 của khoá trên Moodle (2026-12-06): Gendemy + Duolingo + EdTech

**Chính kiến đã chốt:**
- **Bố cục lấy từ Gendemy:** nền phẳng gần trắng `#F5F7F9`, thẻ trắng; trang khoá học kiểu "chi tiết khoá + lộ trình"; trang học có mục lục bài bên trái và vạch tiến độ trên cùng.
- **Tính cách lấy từ Duolingo:** nút 3D (cạnh dưới 4px), viền 2px `#E5E5E5`, bo 16px, nhãn tròn chữ hoa, thanh tiến độ 12px có vệt sáng, ô số liệu có icon trong ô màu.
- **Màu EdTech, không màu của ai khác:**
  - Teal Canva là màu chính, tím là màu phụ.
  - Banner dùng gradient đậm `#00646B → #2459D6 → #4022BB` nên chữ trắng đạt AA.
  - Xanh lá Duolingo chỉ dùng cho nghĩa "đã xong".
- **Bỏ hẳn:**
  - Hoa văn nền (lưới ô, vệt màu): màu phải đến từ banner, ảnh bìa và ếch.
  - Ếch to chiếm giữa trang: ếch lui vào banner, kèm bong bóng thoại 1–2 câu.
  - "Bản đồ" ô module: thay bằng lộ trình có tên từng hoạt động.
- **Lộ trình:**
  - Mỗi phần là một thẻ `<details>` (bàn phím mở/gập được). Phần đang học mở sẵn và có viền teal.
  - Mỗi hoạt động gồm: icon trong ô màu theo loại, chấm màu và nhãn loại (Video, Bài đọc, Kiểm tra nhanh, Nộp sản phẩm, Phiếu kỹ năng, Tương tác, Trò chơi, Chứng nhận…), trạng thái (Đã xong / Học tiếp / 🔒).
  - Tiền tố "Bài 0.1 · " được bỏ khi đã nằm trong bài. Tên phần "Module 0 · Nền tảng…" tách thành nhãn nhỏ "MODULE 0" và tên lớn.
- **Code:**
  - `assistant::hero()`: thêm `map[].groups/items/kicker/title/badge`.
  - `templates/hero.mustache`: viết lại.
  - `styles.css`: mục "Trang khoá học phía học viên (v3)" và "Giao diện v3".
  - `hook_callbacks`: thêm thanh `.edt-topprogress` (dùng `core_completion\progress`).

## 6i. Danh mục hình ảnh, icon cần làm (2026-12-06)

Danh mục đầy đủ (khoảng 140 đầu mục, chia P1 / P2 / P3) ở [`DANH-MUC-HINH-ANH-ICON.md`](DANH-MUC-HINH-ANH-ICON.md).

Điểm chốt:
- Bỏ emoji làm icon giao diện.
- Icon 3D cho phần thưởng lấy từ 3dicons (CC0).
- Icon nét dùng một bộ duy nhất là Phosphor (MIT).
- Ếch Tếch là minh hoạ chính. Storyset chỉ dùng phụ, phải có credit và không đưa vào file học viên tải về.
- Hiệu ứng theo tên Animista, luôn tắt khi bật giảm chuyển động.

Cập nhật khi xem lại 06/12/2026:
- **3dicons:** hiện có hơn 1.500 bản render và có Editor đổi màu / góc nhìn.
- **Storyset:** điều khoản cấm cho bên thứ ba dùng lại nội dung.
- **Iconbuddy:** có bản Pro trọn đời, nhưng không cần dùng.
