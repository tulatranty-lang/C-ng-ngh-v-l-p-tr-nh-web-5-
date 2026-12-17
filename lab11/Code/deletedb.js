const mongoose = require('mongoose');

const userSchema = new mongoose.Schema({
    name: String,
    age: Number
});

const user = mongoose.model('user', userSchema);

const deleteUser = async () => {
    try {
        await mongoose.connect(
            'mongodb://127.0.0.1:27017/webnhom4'
        );

        const result = await user.deleteOne({
            name: "quannew"
        });

        console.log("Delete result:", result);

        const userFind = await user.findOne({
            name: "quannew"
        });

        console.log("Delete user:", userFind);
    } catch (err) {
        console.log(err);
    } finally {
        await mongoose.disconnect();
    }
};

deleteUser();