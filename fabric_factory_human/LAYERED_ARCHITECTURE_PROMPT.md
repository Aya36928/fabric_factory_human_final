اهPrompt: التحقق من Layered Architecture

استخدم هذا الـ Prompt مع Codex أو أي مساعد ذكي:

---

## الـ Prompt:

```
أنت خبير معمارية البرمجيات. أنا أملك مشروع PHP ويريد أتأكد إذا الكود يتبع Layered Architecture.

فحص هذا الكود وأخبرني:

1️⃣ **هل هناك فصل واضح بين الطبقات؟**
   - ✅ Presentation Layer (Views + Controllers)
   - ✅ Application/Service Layer (Business Logic)
   - ✅ Repository Layer (Database Access Only)
   - ✅ Model Layer (Data Objects)
   - ✅ Core Layer (Database Connection + Helpers)

2️⃣ **معايير التحقق:**
   - هل ملفات الـ Routes/Controllers نحيفة وتستدعي Services فقط؟ (ليس Database مباشرة)
   - هل ملفات الـ Views بدون منطق معقد؟ (Presentation Only)
   - هل SQL موجود فقط في Repository classes؟
   - هل Services تستدعي Repositories وليس Database مباشرة؟
   - هل الـ Models كائنات بيانات بسيطة؟

3️⃣ **أعطيني:**
   - قائمة بـ Modules التي تتبع Layered Architecture ✅
   - قائمة بـ Modules التي لا تتبع المعمارية ❌
   - النسبة المئوية للـ Layered Code من الكود الكلي
   - أكبر 3 مشاكل في المعمارية
   - أولويات الـ Migration

4️⃣ **أمثلة من الكود:**
   - أظهر سطور من الملفات غير Layered (Direct SQL queries)
   - أظهر كيف يجب تكون المعمارية الصحيحة
```

---

## كيف تستخدمه:

### مع GitHub Copilot:
1. افتح ملف من المشروع
2. اكتب الـ Prompt في Chat
3. ضع اختيار المشروع كاملاً أو ملفات معينة

### مع Claude / ChatGPT:
1. انسخ الـ Prompt
2. الصق الملفات المهمة من المشروع
3. اطلب التحليل

### مع Codeium Codex:
1. في الـ Command Palette: "Ask Codeium"
2. الصق الـ Prompt
3. أضف reference للملفات المهمة

---

## ملفات مهمة للفحص:

```
/public/                          → Routes/Entry Points
/app/Controllers/                 → Request Handlers (يجب يكون فارغ أو خفيف)
/app/Services/                    → Business Logic
/app/Repositories/                → Database Queries Only
/app/Models/                      → Data Objects
/views/                          → Presentation Only
/includes/                        → Helpers + Config
```

---

## علامات تحذير 🚨:

```php
// ❌ Bad (مباشرة SQL في الـ Page)
$result = $conn->query("SELECT * FROM users");
while ($row = $result->fetch_assoc()) {
    echo $row['name'];
}

// ✅ Good (عبر Repository)
$userService = new UserService($conn);
$users = $userService->getAll();
foreach ($users as $user) {
    echo $user->getName();
}
```

---

